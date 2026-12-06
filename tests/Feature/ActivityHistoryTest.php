<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\PaymentFixtures;
use Tests\TestCase;

class ActivityHistoryTest extends TestCase
{
    use RefreshDatabase, PaymentFixtures;

    protected function setUp(): void
    {
        parent::setUp();
        $this->paymentFixtures();
        // Mode satu lokasi kerja menolak usaha dengan lebih dari satu cabang aktif.
        $this->otherBranch->update(['is_active' => false]);
    }

    public function test_activity_history_reads_as_plain_language_for_owner(): void
    {
        $order = $this->makeOrder();
        Payment::create([
            'order_id' => $order->id, 'recorded_by' => $this->cashier->id,
            'method' => 'qris', 'status' => 'pending', 'amount' => $order->total,
        ]);
        AuditLog::create([
            'business_id' => $this->business->id, 'user_id' => $this->cashier->id,
            'action' => 'payment.confirmed', 'subject_type' => 'payment', 'subject_id' => 1,
            'details' => ['order_id' => $order->id, 'amount' => $order->total, 'attempt_id' => 1,
                'verification_note' => 'Dana masuk terpantau pada mutasi merchant.'],
        ]);

        $this->actingAs($this->owner)->get(route('owner.audit.index'))
            ->assertOk()
            ->assertSee('Mengonfirmasi pembayaran lunas')
            ->assertSee('Nominal Rp')
            ->assertSee('Catatan dana masuk: Dana masuk terpantau pada mutasi merchant.')
            ->assertSee('Pembayaran')
            ->assertDontSee('payment.confirmed')
            ->assertDontSee('verification_note')
            ->assertDontSee('&quot;order_id&quot;', false);
    }

    public function test_activity_history_shows_status_change_and_money_in_plain_words(): void
    {
        AuditLog::create([
            'business_id' => $this->business->id, 'user_id' => $this->owner->id,
            'action' => 'order.status_changed', 'subject_type' => 'order', 'subject_id' => 7,
            'details' => ['from' => 'received', 'to' => 'processing'],
        ]);
        AuditLog::create([
            'business_id' => $this->business->id, 'user_id' => $this->owner->id,
            'action' => 'shift.closed', 'subject_type' => 'cash_shift', 'subject_id' => 3,
            'details' => ['branch_id' => 1, 'expected_cash' => 400000, 'closing_cash' => 395000, 'difference' => -5000],
        ]);

        $this->actingAs($this->owner)->get(route('owner.audit.index'))
            ->assertOk()
            ->assertSee('Mengubah status pesanan')
            ->assertSee('Dari diterima ke diproses')
            ->assertSee('Menutup shift kasir')
            ->assertSee('Selisih Rp -5.000')
            ->assertDontSee('order.status_changed')
            ->assertDontSee('shift.closed');
    }

    public function test_activity_history_detail_panel_uses_labels_not_raw_keys(): void
    {
        AuditLog::create([
            'business_id' => $this->business->id, 'user_id' => $this->owner->id,
            'action' => 'payment.rejected', 'subject_type' => 'payment', 'subject_id' => 2,
            'details' => ['order_id' => 9, 'amount' => 25000, 'attempt_id' => 4, 'reason' => 'Bukti tidak sesuai mutasi.'],
        ]);

        $this->actingAs($this->owner)->get(route('owner.audit.index'))
            ->assertOk()
            ->assertSee('Menolak pembayaran')
            ->assertSee('Alasan penolakan')
            ->assertSee('Bukti tidak sesuai mutasi.')
            ->assertDontSee('attempt_id')
            ->assertDontSee('rejection_reason');
    }

    public function test_cashier_cannot_open_activity_history(): void
    {
        $this->actingAs($this->cashier)->get(route('owner.audit.index'))->assertForbidden();
    }
}
