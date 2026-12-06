<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\BusinessSetting;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\PaymentFixtures;
use Tests\TestCase;

class QrisSettingsReceiptTest extends TestCase
{
    use RefreshDatabase, PaymentFixtures;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('features.multi_branch', true);
        $this->paymentFixtures();
        Storage::fake('local');
    }

    public function test_owner_configures_one_private_qris_image_for_the_business(): void
    {
        $this->actingAs($this->owner)->get(route('owner.qris.edit'))
            ->assertOk()->assertSee('QRIS usaha');

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertRedirect(route('owner.qris.edit'))->assertSessionHasNoErrors();

        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $this->assertNotNull($setting->qris_image_path);
        Storage::disk('local')->assertExists($setting->qris_image_path);
        $this->assertStringStartsWith('qris/'.$this->business->id.'/', $setting->qris_image_path);
        $this->assertDatabaseCount('business_settings', 1);
        $this->actingAs($this->owner)->get(route('owner.qris.edit'))
            ->assertOk()->assertSee('data:image/png;base64,');
    }

    public function test_qris_upload_and_replacement_are_audited_for_the_right_business(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('first.png'),
        ])->assertSessionHasNoErrors();
        $firstPath = BusinessSetting::where('business_id', $this->business->id)->sole()->qris_image_path;
        $firstLog = AuditLog::where('action', 'qris.updated')->sole();
        $this->assertSame($this->business->id, $firstLog->business_id);
        $this->assertSame($this->owner->id, $firstLog->user_id);
        $this->assertSame($firstPath, $firstLog->details['after']);
        $this->assertNull($firstLog->details['before']);

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('second.png'),
        ])->assertSessionHasNoErrors();
        $secondPath = BusinessSetting::where('business_id', $this->business->id)->sole()->qris_image_path;
        $secondLog = AuditLog::where('action', 'qris.updated')->latest('id')->firstOrFail();
        $this->assertNotSame($firstPath, $secondPath);
        $this->assertSame($firstPath, $secondLog->details['before']);
        $this->assertSame($secondPath, $secondLog->details['after']);
        $this->assertSame(2, AuditLog::where('action', 'qris.updated')->count());
    }

    public function test_owner_can_upload_jpeg_and_webp_images_as_well_as_png(): void
    {
        foreach (['jpg' => 'image/jpeg', 'webp' => 'image/webp'] as $extension => $mime) {
            $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
                'qris_image' => UploadedFile::fake()->image('merchant.'.$extension),
            ])->assertSessionHasNoErrors();
            $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
            Storage::disk('local')->assertExists($setting->qris_image_path);
            $this->get(route('owner.qris.edit'))->assertOk()->assertSee('data:'.$mime.';base64,');
        }
    }

    public function test_failed_qris_storage_keeps_previous_image_and_does_not_audit_a_change(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('working.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $oldPath = $setting->qris_image_path;
        $disk = Storage::disk('local');
        $failedDisk = \Mockery::mock($disk)->makePartial();
        $failedDisk->shouldReceive('putFileAs')->andReturn(false);
        Storage::shouldReceive('disk')->with('local')->andReturn($failedDisk);

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('failed.png'),
        ])->assertSessionHasErrors('qris_image');
        $this->assertSame($oldPath, $setting->fresh()->qris_image_path);
        $disk->assertExists($oldPath);
        $this->assertSame(1, AuditLog::where('action', 'qris.updated')->count());
    }

    public function test_replacing_qris_deletes_only_the_previous_image(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('first.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $previous = $setting->qris_image_path;

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('second.png'),
        ])->assertSessionHasNoErrors();
        $updated = $setting->fresh();
        $this->assertNotSame($previous, $updated->qris_image_path);
        Storage::disk('local')->assertMissing($previous);
        Storage::disk('local')->assertExists($updated->qris_image_path);
        $this->assertDatabaseCount('business_settings', 1);
    }

    public function test_failed_old_qris_deletion_is_reported_without_undoing_new_image(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('first.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $oldPath = $setting->qris_image_path;
        $disk = Storage::disk('local');
        $failedDisk = \Mockery::mock($disk)->makePartial();
        $failedDisk->shouldReceive('delete')->with($oldPath)->twice()->andReturn(false);
        Storage::shouldReceive('disk')->with('local')->andReturn($failedDisk);

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('second.png'),
        ])->assertRedirect(route('owner.qris.edit'))
            ->assertSessionHasNoErrors()->assertSessionHas('qris_cleanup_warning');
        $newPath = $setting->fresh()->qris_image_path;
        $this->assertNotSame($oldPath, $newPath);
        $disk->assertExists([$oldPath, $newPath]);
        $this->assertSame(2, AuditLog::where('action', 'qris.updated')->count());
        $this->get(route('owner.qris.edit'))->assertOk()->assertSee('Gambar lama belum terhapus.');
    }

    public function test_owner_can_find_qris_settings_in_navigation_but_cashier_cannot(): void
    {
        $url = route('owner.qris.edit');
        $this->actingAs($this->owner)->get(route('dashboard'))->assertOk()->assertSee($url, false)->assertSee('QRIS usaha');
        $this->actingAs($this->cashier)->get(route('dashboard'))->assertOk()->assertDontSee($url, false);
    }

    public function test_cashier_cannot_configure_or_view_business_qris_settings(): void
    {
        $this->actingAs($this->cashier)->get(route('owner.qris.edit'))->assertForbidden();
        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('cashier.png'),
        ])->assertForbidden();
        $this->assertDatabaseCount('business_settings', 0);
    }

    public function test_replacement_never_deletes_another_business_image_even_if_stored_path_is_wrong(): void
    {
        $this->actingAs($this->foreignOwner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('foreign.png'),
        ])->assertSessionHasNoErrors();
        $foreignPath = BusinessSetting::where('business_id', $this->foreignOwner->business_id)
            ->sole()->qris_image_path;
        $this->business->settings()->create(['qris_image_path' => $foreignPath]);

        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('owner.png'),
        ])->assertSessionHasNoErrors();
        Storage::disk('local')->assertExists($foreignPath);
        $this->assertNotSame($foreignPath, $this->business->settings->qris_image_path);
    }

    public function test_qris_path_traversal_cannot_show_another_business_image(): void
    {
        $this->actingAs($this->foreignOwner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('foreign.png'),
        ])->assertSessionHasNoErrors();
        $foreignPath = BusinessSetting::where('business_id', $this->foreignOwner->business_id)
            ->sole()->qris_image_path;
        $forged = 'qris/'.$this->business->id.'/../'.$this->foreignOwner->business_id.'/'.basename($foreignPath);
        $this->business->settings()->create(['qris_image_path' => $forged]);

        $this->actingAs($this->owner)->get(route('owner.qris.edit'))
            ->assertOk()->assertDontSee('data:image/');
    }

    public function test_another_business_cannot_see_or_replace_the_first_business_qris(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('private.png'),
        ])->assertSessionHasNoErrors();
        $original = BusinessSetting::where('business_id', $this->business->id)->sole();
        $contents = Storage::disk('local')->get($original->qris_image_path);

        $this->actingAs($this->foreignOwner)->get(route('owner.qris.edit'))
            ->assertOk()->assertDontSee('data:image/')->assertSee('Belum ada gambar QRIS');
        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('different.jpg'),
        ])->assertSessionHasNoErrors();
        $foreign = BusinessSetting::where('business_id', $this->foreignOwner->business_id)->sole();
        $this->assertNotSame($original->qris_image_path, $foreign->qris_image_path);
        $this->assertSame($contents, Storage::disk('local')->get($original->qris_image_path));
        $this->assertSame($original->qris_image_path, $original->fresh()->qris_image_path);
        $this->assertDatabaseCount('business_settings', 2);
    }

    public function test_pending_qris_receipt_prints_private_image_and_not_paid_warning_in_both_paper_widths(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertSessionHasNoErrors();
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id, 'method' => 'qris', 'status' => 'pending',
        ]);

        foreach (['58', '80'] as $paper) {
            $this->actingAs($this->cashier)->get(route('orders.receipt', [
                'order' => $order->id, 'paper' => $paper,
            ]))->assertOk()
                ->assertSee('width:'.$paper.'mm', false)
                ->assertSee('data:image/png;base64,')
                ->assertSee('Belum dibayar')
                ->assertSee('Menunggu konfirmasi');
        }
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
    }

    public function test_both_branches_of_same_business_share_the_one_qris_image(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertSessionHasNoErrors();
        $order = $this->makeOrder($this->otherBranch);
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->otherCashier->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);
        $this->actingAs($this->otherCashier)->get(route('orders.receipt', $order->id))
            ->assertOk()->assertSee('data:image/png;base64,')->assertSee('Belum dibayar');
        $this->assertDatabaseCount('business_settings', 1);
    }

    public function test_owner_can_reach_qris_settings_from_pending_qris_receipt_but_cashier_cannot(): void
    {
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);

        $this->actingAs($this->owner)->get(route('orders.receipt', $order->id))
            ->assertOk()->assertSee(route('owner.qris.edit'))
            ->assertSee('Atur QRIS usaha');
        $this->actingAs($this->cashier)->get(route('orders.receipt', $order->id))
            ->assertOk()->assertDontSee(route('owner.qris.edit'));
    }

    public function test_invalid_image_upload_preserves_existing_qris_and_rejects_unsupported_content(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('original.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $path = $setting->qris_image_path;

        foreach ([
            UploadedFile::fake()->create('graphic.svg', 1, 'image/svg+xml'),
            UploadedFile::fake()->create('not-an-image.png', 1, 'image/png'),
            UploadedFile::fake()->image('oversized.png')->size(2049),
        ] as $invalid) {
            $response = $this->patch(route('owner.qris.update'), ['qris_image' => $invalid]);
            $this->assertTrue($response->getSession()->has('errors'), $invalid->getClientOriginalName());
            $response->assertSessionHasErrors('qris_image');
            $this->assertSame($path, $setting->fresh()->qris_image_path);
            Storage::disk('local')->assertExists($path);
        }
        $this->assertDatabaseCount('business_settings', 1);
    }

    public function test_jpeg_with_dimensions_but_truncated_pixels_cannot_replace_qris(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('working.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $oldPath = $setting->qris_image_path;
        $valid = UploadedFile::fake()->image('photo.jpg', 20, 20)->get();
        $truncated = substr($valid, 0, -32);
        $this->assertNotFalse(@getimagesizefromstring($truncated));

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->createWithContent('truncated.jpg', $truncated),
        ])->assertSessionHasErrors('qris_image');
        $this->assertSame($oldPath, $setting->fresh()->qris_image_path);
        Storage::disk('local')->assertExists($oldPath);
        $this->assertSame(1, AuditLog::where('action', 'qris.updated')->count());
    }

    public function test_jpeg_missing_end_marker_cannot_replace_qris(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('working.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $oldPath = $setting->qris_image_path;
        $valid = UploadedFile::fake()->image('photo.jpg', 20, 20)->get();
        $truncated = substr($valid, 0, -2);
        $this->assertNotFalse(@getimagesizefromstring($truncated));

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->createWithContent('truncated.jpg', $truncated),
        ])->assertSessionHasErrors('qris_image');
        $this->assertSame($oldPath, $setting->fresh()->qris_image_path);
        Storage::disk('local')->assertExists($oldPath);
    }

    public function test_reterminated_jpeg_with_missing_pixels_cannot_replace_qris(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('working.png'),
        ])->assertSessionHasNoErrors();
        $setting = BusinessSetting::where('business_id', $this->business->id)->sole();
        $oldPath = $setting->qris_image_path;
        $valid = UploadedFile::fake()->image('photo.jpg', 20, 20)->get();
        $damaged = substr($valid, 0, -16)."\xFF\xD9";
        $original = imagecreatefromstring($valid);
        $partial = @imagecreatefromstring($damaged);
        $this->assertNotFalse($partial);
        $this->assertNotSame(imagecolorat($original, 10, 19), imagecolorat($partial, 10, 19));
        imagedestroy($original);
        imagedestroy($partial);

        $this->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->createWithContent('damaged.jpg', $damaged),
        ])->assertSessionHasErrors('qris_image');
        $this->assertSame($oldPath, $setting->fresh()->qris_image_path);
        Storage::disk('local')->assertExists($oldPath);
        $this->assertSame(1, AuditLog::where('action', 'qris.updated')->count());
    }

    public function test_non_pending_or_non_qris_receipts_never_include_a_qr_image_or_payment_prompt(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertSessionHasNoErrors();

        foreach ([['qris', 'paid'], ['qris', 'rejected'], ['transfer', 'pending'], ['cash', 'paid']] as [$method, $status]) {
            $order = $this->makeOrder();
            Payment::create([
                'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
                'method' => $method, 'status' => $status, 'amount' => $order->total,
            ]);
            $this->actingAs($this->cashier)->get(route('orders.receipt', $order->id))
                ->assertOk()->assertDontSee('data:image/')
                ->assertDontSee('Pindai QRIS untuk membayar:')
                ->assertDontSee('Belum dibayar. Menunggu konfirmasi pembayaran.');
        }
        $order = $this->makeOrder();
        $this->get(route('orders.receipt', $order->id))->assertOk()->assertDontSee('data:image/');
    }

    public function test_pending_qris_image_appears_on_order_payment_page(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertSessionHasNoErrors();
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);

        $this->actingAs($this->cashier)->get(route('orders.show', $order->id))
            ->assertOk()
            ->assertSee('Pindai QRIS untuk membayar')
            ->assertSee('data:image/png;base64,')
            ->assertSee('Belum lunas. Pembayaran baru dianggap sah setelah dana masuk diperiksa.');
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
    }

    public function test_order_payment_page_does_not_show_qris_outside_pending_qris(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertSessionHasNoErrors();

        foreach ([['qris', 'paid'], ['qris', 'rejected'], ['transfer', 'pending'], ['cash', 'paid']] as [$method, $status]) {
            $order = $this->makeOrder();
            Payment::create([
                'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
                'method' => $method, 'status' => $status, 'amount' => $order->total,
            ]);
            $this->actingAs($this->cashier)->get(route('orders.show', $order->id))
                ->assertOk()
                ->assertDontSee('Pindai QRIS untuk membayar')
                ->assertDontSee('data:image/');
        }
    }

    public function test_order_payment_page_prompts_when_qris_image_not_configured(): void
    {
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);

        $this->actingAs($this->cashier)->get(route('orders.show', $order->id))
            ->assertOk()
            ->assertSee('Gambar QRIS belum diatur')
            ->assertDontSee('data:image/');
    }

    public function test_other_business_pending_qris_receipt_does_not_leak_configured_image(): void
    {
        $this->actingAs($this->owner)->patch(route('owner.qris.update'), [
            'qris_image' => UploadedFile::fake()->image('merchant.png'),
        ])->assertSessionHasNoErrors();
        $order = $this->makeOrder($this->foreignBranch);
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->foreignOwner->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);
        $this->actingAs($this->foreignOwner)->get(route('orders.receipt', $order->id))
            ->assertOk()->assertDontSee('data:image/')
            ->assertSee('Gambar QRIS belum tersedia')
            ->assertSee('Belum dibayar');
        $this->actingAs($this->cashier)->get(route('orders.receipt', $order->id))
            ->assertNotFound();
    }
}
