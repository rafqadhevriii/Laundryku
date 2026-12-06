<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Support\ValidPaymentImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QrisSettingController extends Controller
{
    public function edit(Request $request): View
    {
        $qrisImage = $request->user()->business->settings?->qrisDataUri();

        return view('owner.qris.edit', compact('qrisImage'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'qris_image' => ['required', File::image()->types(['png', 'jpg', 'jpeg', 'webp'])->max(2048)],
        ]);
        $image = $data['qris_image'];
        $extension = match ($image->getMimeType()) {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            default => null,
        };
        if (! $extension || ! in_array(strtolower($image->getClientOriginalExtension()),
            $extension === 'jpg' ? ['jpg', 'jpeg'] : [$extension], true)
            || ! ValidPaymentImage::accepts($image)) {
            throw ValidationException::withMessages(['qris_image' => 'Pilih gambar PNG, JPEG, atau WebP yang valid.']);
        }
        $business = $request->user()->business;
        $path = null;
        $oldPath = null;
        try {
            DB::transaction(function () use ($business, $request, $data, &$path, &$oldPath) {
                $business->settings()->firstOrCreate([]);
                $setting = $business->settings()->lockForUpdate()->firstOrFail();
                $path = $data['qris_image']->store('qris/'.$business->id, 'local');
                if (! $path) {
                    throw ValidationException::withMessages(['qris_image' => 'Gambar QRIS gagal disimpan. Coba lagi.']);
                }
                $oldPath = $setting->qris_image_path;
                $setting->update(['qris_image_path' => $path]);
                AuditLog::create([
                    'business_id' => $business->id,
                    'user_id' => $request->user()->id,
                    'action' => 'qris.updated',
                    'subject_type' => 'business_setting',
                    'subject_id' => $setting->id,
                    'details' => ['before' => $oldPath, 'after' => $path],
                ]);
            });
        } catch (\Throwable $error) {
            if ($path) Storage::disk('local')->delete($path);
            throw $error;
        }

        $cleanupFailed = false;
        if ($oldPath && $oldPath !== $path && preg_match('~^qris/'.preg_quote((string) $business->id, '~').'/[a-zA-Z0-9_-]+\\.(?:png|jpe?g|webp)$~', $oldPath)) {
            try {
                $disk = Storage::disk('local');
                $cleanupFailed = ! $disk->delete($oldPath) && ! $disk->delete($oldPath);
            } catch (\Throwable $error) {
                $cleanupFailed = true;
                Log::warning('Gambar QRIS lama gagal dihapus.', ['business_id' => $business->id, 'path' => $oldPath, 'error' => $error->getMessage()]);
            }
            if ($cleanupFailed) {
                Log::warning('Gambar QRIS lama masih tersimpan setelah penggantian.', ['business_id' => $business->id, 'path' => $oldPath]);
            }
        }

        $response = redirect()->route('owner.qris.edit')->with('success', 'Gambar QRIS usaha tersimpan.');
        return $cleanupFailed
            ? $response->with('qris_cleanup_warning', 'Gambar lama belum terhapus. Hubungi pengelola untuk pembersihan berkas.')
            : $response;
    }
}
