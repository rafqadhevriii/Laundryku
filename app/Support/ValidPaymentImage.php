<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ValidPaymentImage
{
    public static function accepts(UploadedFile $file): bool
    {
        $bytes = @file_get_contents($file->getRealPath());
        if ($bytes === false || strlen($bytes) > 2 * 1024 * 1024) {
            return false;
        }

        $mime = $file->getMimeType();
        $complete = match ($mime) {
            'image/jpeg' => str_ends_with($bytes, "\xFF\xD9"),
            'image/png' => str_ends_with($bytes, "\x00\x00\x00\x00IEND\xAE\x42\x60\x82"),
            'image/webp' => strlen($bytes) >= 12
                && substr($bytes, 0, 4) === 'RIFF'
                && substr($bytes, 8, 4) === 'WEBP'
                && unpack('V', substr($bytes, 4, 4))[1] === strlen($bytes) - 8,
            default => false,
        };
        if (! $complete || ! function_exists('imagecreatefromstring')) {
            return false;
        }

        $dimensions = @getimagesizefromstring($bytes);
        if (! $dimensions || $dimensions[0] < 1 || $dimensions[1] < 1
            || $dimensions[0] > 8192 || $dimensions[1] > 8192
            || $dimensions[0] * $dimensions[1] > 24000000) {
            return false;
        }

        // gd.jpeg_ignore_warning=0 membuat libjpeg menggagalkan dekode data terpotong,
        // bukan diam-diam mengisi piksel yang hilang.
        $previous = ini_get('gd.jpeg_ignore_warning');
        try {
            if (ini_set('gd.jpeg_ignore_warning', '0') === false || ini_get('gd.jpeg_ignore_warning') !== '0') {
                return false;
            }
            $image = match ($mime) {
                'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
                'image/png' => @imagecreatefrompng($file->getRealPath()),
                'image/webp' => @imagecreatefromwebp($file->getRealPath()),
                default => false,
            };
        } catch (\Throwable) {
            $image = false;
        } finally {
            if ($previous !== false) {
                ini_set('gd.jpeg_ignore_warning', $previous);
            }
        }
        if (! $image) {
            return false;
        }
        imagedestroy($image);

        return true;
    }
}
