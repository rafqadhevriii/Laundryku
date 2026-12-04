<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ActiveBranchContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\PaymentFixtures;
use Tests\TestCase;

class SingleLocationModeTest extends TestCase
{
    use RefreshDatabase, PaymentFixtures;

    protected function setUp(): void
    {
        parent::setUp();
        $this->paymentFixtures();
        config()->set('features.multi_branch', false);
    }

    public function test_owner_uses_sole_location_without_a_switcher_or_branch_gate(): void
    {
        $this->otherBranch->update(['is_active' => false]);
        $key = app(ActiveBranchContext::class)->sessionKey($this->owner);
        $this->actingAs($this->owner)->withSession([$key => $this->otherBranch->id]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('activeBranchId', $this->branch->id)
            ->assertSee('Cabang lain: Segera hadir')
            ->assertDontSee('name="active_branch"', false)
            ->assertSee('href="'.route('orders.create').'"', false);
        $this->get(route('orders.create'))
            ->assertOk()
            ->assertDontSee('Pilih lokasi kerja');
        $this->get(route('owner.reports.index'))
            ->assertOk()
            ->assertDontSee('name="branch_id"', false);
        $this->get(route('owner.reconciliation.index'))
            ->assertOk()
            ->assertDontSee('name="branch_id"', false);
        $this->assertSame($this->branch->id, $this->branch->fresh()->id);
        $this->assertFalse($this->otherBranch->fresh()->is_active);
    }

    public function test_disabled_branch_endpoint_rejects_direct_post_without_writing_session(): void
    {
        $this->actingAs($this->owner);
        $this->post(route('active-branch.update'), [
            'active_branch' => $this->otherBranch->id,
            'return_route' => 'orders.create',
        ])->assertForbidden();
        $this->get(route('dashboard'))->assertForbidden();
        $this->assertDatabaseHas('branches', ['id' => $this->branch->id, 'is_active' => true]);
        $this->assertDatabaseHas('branches', ['id' => $this->otherBranch->id, 'is_active' => true]);
    }

    public function test_sole_location_is_assigned_to_new_cashier_regardless_of_submitted_branch(): void
    {
        $this->otherBranch->update(['is_active' => false]);
        $this->cashier->delete();
        $this->otherCashier->delete();
        $this->actingAs($this->owner)->get(route('owner.cashiers.index'))
            ->assertOk()
            ->assertSee('Akun baru otomatis memakai lokasi kerja aktif.')
            ->assertDontSee('Buat akun dan pilih cabang penugasannya.')
            ->assertDontSee('name="branch_id"', false);
        $this->post(route('owner.cashiers.store'), [
            'name' => 'Kasir Baru', 'username' => 'kasirbaru', 'email' => 'baru@example.test',
            'branch_id' => $this->otherBranch->id,
            'password' => 'testing-password-2026',
            'password_confirmation' => 'testing-password-2026',
        ])->assertSessionHasNoErrors();
        $this->assertSame($this->branch->id, User::where('username', 'kasirbaru')->firstOrFail()->branch_id);
    }

    public function test_direct_report_branch_filter_is_unavailable_even_for_the_sole_location(): void
    {
        $this->otherBranch->update(['is_active' => false]);
        $this->actingAs($this->owner);

        foreach (['owner.reports.index', 'owner.operational.index', 'owner.reconciliation.index',
            'owner.reports.export', 'owner.operational.excel'] as $route) {
            $this->get(route($route, ['branch_id' => $this->branch->id]))
                ->assertSessionHasErrors('branch_id');
        }

        $this->get(route('owner.reports.index'))->assertOk()
            ->assertDontSee('name="branch_id"', false);
        $this->get(route('owner.reconciliation.index'))->assertOk()
            ->assertDontSee('name="branch_id"', false);
    }

    public function test_no_active_location_fails_closed_without_creating_records(): void
    {
        $this->branch->update(['is_active' => false]);
        $this->otherBranch->update(['is_active' => false]);
        $this->actingAs($this->owner);

        $this->get(route('dashboard'))->assertForbidden();
        $this->post(route('customers.store'), ['name' => 'Tidak tersimpan'])
            ->assertForbidden();
        $this->assertDatabaseMissing('customers', ['name' => 'Tidak tersimpan']);
    }

    public function test_cashier_cannot_operate_when_business_has_multiple_active_locations(): void
    {
        $this->actingAs($this->cashier);
        $this->get(route('dashboard'))->assertForbidden();
        $this->post(route('customers.store'), ['name' => 'Tidak tersimpan'])
            ->assertForbidden();
        $this->assertDatabaseMissing('customers', ['name' => 'Tidak tersimpan']);
    }

    public function test_multiple_active_locations_fail_closed_for_new_records_and_report_filter(): void
    {
        $this->actingAs($this->owner);
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('orders.create'))->assertForbidden();
        $this->post(route('customers.store'), ['name' => 'Tidak tersimpan', 'branch_id' => $this->branch->id])
            ->assertForbidden();
        $this->assertDatabaseMissing('customers', ['name' => 'Tidak tersimpan']);
        $this->get(route('owner.reports.index', ['branch_id' => $this->branch->id]))
            ->assertForbidden();
        $this->get(route('owner.reports.index'))->assertForbidden();
    }
}
