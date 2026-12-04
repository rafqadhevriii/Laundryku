<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\PaymentFixtures;
use Tests\TestCase;

class PaymentEvidenceTest extends TestCase
{
    use RefreshDatabase, PaymentFixtures;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('features.multi_branch', true);
        $this->paymentFixtures();
        Storage::fake('local');
    }

    public function test_transfer_requires_photo_and_never_marks_payment_paid_on_upload(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer', 'reference' => 'TR-1',
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payments', 0);
        $this->post(route('payments.store', $order->id), [
            'method' => 'transfer', 'reference' => 'TR-1',
            'proof' => UploadedFile::fake()->image('bukti.png'),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $payment = Payment::where('order_id', $order->id)->sole();
        $this->assertSame('pending', $payment->status);
        $attempt = $payment->attempts()->sole();
        $this->assertNotEmpty($attempt->proof_path);
        Storage::disk('local')->assertExists($attempt->proof_path);
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_transaction_retry_reuses_transfer_photo_path_without_orphans(): void
    {
        $order = $this->makeOrder();
        $paths = [];
        $disk = Storage::disk('local');
        $spy = \Mockery::mock($disk)->makePartial();
        $spy->shouldReceive('putFileAs')->andReturnUsing(function ($directory, $file, $name, $options) use ($disk, &$paths) {
            $path = $disk->putFileAs($directory, $file, $name, $options);
            $paths[] = $path;
            return $path;
        });
        Storage::shouldReceive('disk')->with('local')->andReturn($spy);
        $connection = \Illuminate\Support\Facades\DB::connection();
        \Illuminate\Support\Facades\DB::partialMock()->shouldReceive('transaction')->once()->andReturnUsing(function ($callback, $attempts) use ($connection) {
            $this->assertSame(3, $attempts);
            try {
                $connection->transaction($callback, 1);
                $this->fail('Percobaan pertama semestinya gagal.');
            } catch (\RuntimeException $error) {
                $this->assertSame('gagal setelah unggah', $error->getMessage());
            }
            return $connection->transaction($callback, 1);
        });
        $attempts = 0;
        \App\Models\PaymentAttempt::creating(function () use (&$attempts) {
            if (++$attempts === 1) {
                throw new \RuntimeException('gagal setelah unggah');
            }
        });

        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer', 'proof' => UploadedFile::fake()->image('retry.png'),
        ])->assertSessionHasNoErrors();
        $this->assertSame(2, $attempts);
        $this->assertCount(2, $paths);
        $this->assertSame($paths[0], $paths[1]);
        $disk->assertExists($paths[1]);
        $this->assertSame([$paths[1]], $disk->allFiles('payment-proofs/'.$this->business->id.'/'.$order->id));
        $this->assertTrue($connection->table('payment_attempts')->where('proof_path', $paths[1])->exists());
        $this->assertSame(1, $connection->table('payments')->count());
        $this->assertSame(1, $connection->table('payment_attempts')->count());
    }

    public function test_transfer_retry_requires_new_photo_and_keeps_previous_attempt_photo(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer', 'proof' => UploadedFile::fake()->image('first.png'),
        ])->assertSessionHasNoErrors();
        $payment = Payment::where('order_id', $order->id)->sole();
        $original = $payment->attempts()->sole()->proof_path;
        $this->actingAs($this->owner)->patch(route('payments.reject', $order->id), ['notes' => 'Belum masuk'])->assertSessionHasNoErrors();
        $this->actingAs($this->cashier)->post(route('payments.retry', $order->id), [
            'method' => 'transfer',
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payment_attempts', 1);
        $this->post(route('payments.retry', $order->id), [
            'method' => 'transfer', 'proof' => UploadedFile::fake()->image('second.png'),
        ])->assertSessionHasNoErrors();
        $attempts = PaymentAttempt::where('payment_id', $payment->id)->orderBy('attempt_number')->get();
        $this->assertCount(2, $attempts);
        $this->assertSame($original, $attempts[0]->proof_path);
        $this->assertNotSame($original, $attempts[1]->proof_path);
        Storage::disk('local')->assertExists([$original, $attempts[1]->proof_path]);
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_proof_is_private_and_scoped_to_order_and_active_branch(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer', 'proof' => UploadedFile::fake()->image('private.png'),
        ])->assertSessionHasNoErrors();
        $attempt = Payment::where('order_id', $order->id)->sole()->attempts()->sole();
        $url = route('payments.proof', [$order->id, $attempt->id]);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->actingAs($this->otherCashier)->get($url)->assertNotFound();
        $this->actingAs($this->foreignOwner)->get($url)->assertNotFound();
        $this->actingAs($this->owner)->get($url)->assertOk();
        $this->get(route('payments.proof', [$order->id, $attempt->id + 99]))->assertNotFound();
    }

    public function test_invalid_proof_does_not_record_a_payment(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer', 'proof' => UploadedFile::fake()->create('fake.svg', 1, 'image/svg+xml'),
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payment_attempts', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_truncated_jpeg_header_cannot_be_used_as_transfer_proof(): void
    {
        $order = $this->makeOrder();
        $invalidJpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer',
            'proof' => UploadedFile::fake()->createWithContent('broken.jpg', $invalidJpeg),
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payment_attempts', 0);
    }

    public function test_jpeg_with_dimensions_but_truncated_pixels_cannot_be_used_as_transfer_proof(): void
    {
        $order = $this->makeOrder();
        $valid = UploadedFile::fake()->image('photo.jpg', 20, 20)->get();
        $truncated = substr($valid, 0, -32);
        $this->assertNotFalse(@getimagesizefromstring($truncated));

        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer',
            'proof' => UploadedFile::fake()->createWithContent('truncated.jpg', $truncated),
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payment_attempts', 0);
    }

    public function test_jpeg_missing_end_marker_cannot_be_used_as_transfer_proof(): void
    {
        $order = $this->makeOrder();
        $valid = UploadedFile::fake()->image('photo.jpg', 20, 20)->get();
        $truncated = substr($valid, 0, -2);
        $this->assertNotFalse(@getimagesizefromstring($truncated));

        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer',
            'proof' => UploadedFile::fake()->createWithContent('truncated.jpg', $truncated),
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_reterminated_jpeg_with_missing_pixels_cannot_be_used_as_transfer_proof(): void
    {
        $order = $this->makeOrder();
        $valid = UploadedFile::fake()->image('photo.jpg', 20, 20)->get();
        $damaged = substr($valid, 0, -16)."\xFF\xD9";
        $original = imagecreatefromstring($valid);
        $partial = @imagecreatefromstring($damaged);
        $this->assertNotFalse($partial);
        $this->assertNotSame(imagecolorat($original, 10, 19), imagecolorat($partial, 10, 19));
        imagedestroy($original);
        imagedestroy($partial);

        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer',
            'proof' => UploadedFile::fake()->createWithContent('damaged.jpg', $damaged),
        ])->assertSessionHasErrors('proof');
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payment_attempts', 0);
    }

    public function test_valid_progressive_jpeg_remains_accepted_and_gd_setting_is_restored(): void
    {
        $order = $this->makeOrder();
        $image = imagecreatefromstring(UploadedFile::fake()->image('source.jpg', 20, 20)->get());
        imageinterlace($image, true);
        ob_start();
        imagejpeg($image);
        $progressive = ob_get_clean();
        imagedestroy($image);
        $this->assertNotFalse(strpos($progressive, "\xFF\xC2"));
        $previousSetting = ini_get('gd.jpeg_ignore_warning');

        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer',
            'proof' => UploadedFile::fake()->createWithContent('progressive.jpg', $progressive),
        ])->assertSessionHasNoErrors();
        $this->assertSame($previousSetting, ini_get('gd.jpeg_ignore_warning'));
        $this->assertSame('pending', Payment::where('order_id', $order->id)->sole()->status);
    }

    public function test_truncated_png_cannot_be_used_as_transfer_proof(): void
    {
        $order = $this->makeOrder();
        $valid = UploadedFile::fake()->image('photo.png', 40, 40)->get();
        $truncated = substr($valid, 0, -24)."\x00\x00\x00\x00IEND\xAE\x42\x60\x82";
        $this->assertNotFalse(@getimagesizefromstring($truncated));

        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'transfer',
            'proof' => UploadedFile::fake()->createWithContent('damaged.png', $truncated),
        ])->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payment_attempts', 0);
    }

    public function test_cashier_can_confirm_own_pending_payment_only_with_verification_note(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'qris',
        ])->assertSessionHasNoErrors();
        $this->patch(route('payments.confirm', $order->id))->assertSessionHasErrors('verification_note');
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
        $this->patch(route('payments.confirm', $order->id), [
            'verification_note' => 'Dana masuk terpantau pada mutasi merchant.',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'paid', 'confirmed_by' => $this->cashier->id]);
        $attempt = Payment::where('order_id', $order->id)->sole()->attempts()->sole();
        $this->assertSame('paid', $attempt->status);
        $this->assertSame($this->cashier->id, $attempt->confirmed_by);
        $this->assertSame('Dana masuk terpantau pada mutasi merchant.', $attempt->verification_note);
        $this->assertSame('Dana masuk terpantau pada mutasi merchant.', AuditLog::where('action', 'payment.confirmed')->sole()->details['verification_note']);
    }

    public function test_cashier_cannot_confirm_another_cashiers_payment_in_same_branch(): void
    {
        $order = $this->makeOrder();
        $colleague = $this->makeUser('samebranchcashier', 'cashier', $this->branch);
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'qris',
        ])->assertSessionHasNoErrors();

        $this->actingAs($colleague)->patch(route('payments.confirm', $order->id), [
            'verification_note' => 'Mutasi penerima sudah diperiksa.',
        ])->assertForbidden();
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
        $this->assertDatabaseMissing('audit_logs', ['action' => 'payment.confirmed']);

        $this->actingAs($this->owner)->patch(route('payments.confirm', $order->id), [
            'verification_note' => 'Dana masuk pada mutasi penerima.',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'paid', 'confirmed_by' => $this->owner->id]);
    }

    public function test_cashier_cannot_confirm_other_branch_or_reconfirm_paid_payment(): void
    {
        $order = $this->makeOrder($this->otherBranch);
        $this->actingAs($this->otherCashier)->post(route('payments.store', $order->id), ['method' => 'qris'])->assertSessionHasNoErrors();
        $this->actingAs($this->cashier)->patch(route('payments.confirm', $order->id), ['verification_note' => 'Cek mutasi'])->assertNotFound();
        $this->actingAs($this->otherCashier)->patch(route('payments.confirm', $order->id), ['verification_note' => 'Sudah masuk'])->assertSessionHasNoErrors();
        $this->patch(route('payments.confirm', $order->id), ['verification_note' => 'Ulang'])->assertSessionHasErrors('payment');
        $this->assertSame(1, AuditLog::where('action', 'payment.confirmed')->count());
    }

    public function test_cashier_can_reject_pending_digital_with_reason(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), ['method' => 'qris'])->assertSessionHasNoErrors();
        $this->patch(route('payments.reject', $order->id), ['notes' => 'Dana tidak masuk pada mutasi'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'rejected', 'confirmed_by' => $this->cashier->id]);
    }

    public function test_cashier_cannot_reject_another_cashiers_pending_digital_payment(): void
    {
        $order = $this->makeOrder();
        $colleague = $this->makeUser('samebranchcashier', 'cashier', $this->branch);
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'qris',
        ])->assertSessionHasNoErrors();
        $this->actingAs($colleague)->patch(route('payments.reject', $order->id), [
            'notes' => 'Tidak ada dana masuk.',
        ])->assertForbidden();
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
        $this->assertDatabaseMissing('audit_logs', ['action' => 'payment.rejected']);
    }

    public function test_decision_forms_are_visible_only_to_recording_cashier_or_owner_for_pending_digital(): void
    {
        $order = $this->makeOrder();
        $colleague = $this->makeUser('samebranchcashier', 'cashier', $this->branch);
        $this->actingAs($this->cashier)->post(route('payments.store', $order->id), [
            'method' => 'qris',
        ])->assertSessionHasNoErrors();

        $this->actingAs($colleague)->get(route('orders.show', $order->id))
            ->assertOk()->assertDontSee('Konfirmasi Lunas')->assertDontSee('Tolak Pembayaran');
        $this->actingAs($this->cashier)->get(route('orders.show', $order->id))
            ->assertOk()->assertSee('Konfirmasi Lunas')->assertSee('Tolak Pembayaran');
        $this->actingAs($this->owner)->get(route('orders.show', $order->id))
            ->assertOk()->assertSee('Konfirmasi Lunas')->assertSee('Tolak Pembayaran');
    }

    public function test_legacy_pending_cash_payment_has_no_digital_decision_forms(): void
    {
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'cash', 'status' => 'pending', 'amount' => $order->total,
        ]);
        $this->actingAs($this->cashier)->get(route('orders.show', $order->id))
            ->assertOk()->assertDontSee('Konfirmasi Lunas')->assertDontSee('Tolak Pembayaran');
    }

    public function test_cashier_cannot_reject_legacy_pending_cash_payment(): void
    {
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'cash', 'status' => 'pending', 'amount' => $order->total,
        ]);
        $this->actingAs($this->cashier)->patch(route('payments.reject', $order->id), [
            'notes' => 'Tidak dapat ditolak sebagai pembayaran digital.',
        ])->assertSessionHasErrors('payment');
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
        $this->assertDatabaseMissing('audit_logs', ['action' => 'payment.rejected']);
    }

    public function test_foreign_payment_decisions_are_hidden_before_form_validation(): void
    {
        $foreignOrder = $this->makeOrder($this->otherBranch);
        $this->actingAs($this->cashier)
            ->patch(route('payments.confirm', $foreignOrder->id))
            ->assertNotFound();
        $this->patch(route('payments.reject', $foreignOrder->id))
            ->assertNotFound();
    }
}
