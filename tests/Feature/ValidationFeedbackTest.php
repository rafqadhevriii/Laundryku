<?php

namespace Tests\Feature;

use App\Models\{Branch, Business, Customer, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifikasi validasi server-side dan feedback notification.
 * Ini melengkapi pengujian manual yang tidak bisa diselesaikan lewat browser
 * karena submit form memerlukan CSRF dan sesi yang valid.
 */
class ValidationFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $business = Business::create(['name' => 'Usaha Uji', 'code' => 'VF']);
        $branch = Branch::create(['business_id' => $business->id, 'name' => 'Cabang Utama', 'code' => 'UT']);
        $this->owner = User::create([
            'business_id' => $business->id,
            'branch_id' => $branch->id,
            'name' => 'Pemilik',
            'username' => 'pemilik',
            'email' => 'p@uji.test',
            'password' => bcrypt('rahasia'),
            'role' => 'owner',
            'is_active' => true,
        ]);
    }

    public function test_empty_customer_form_returns_validation_errors_without_saving(): void
    {
        $before = Customer::count();

        $this->actingAs($this->owner)
            ->post(route('customers.store'), [])
            ->assertSessionHasErrors(['name']);

        $this->assertSame($before, Customer::count(), 'Data tidak boleh tersimpan saat validasi gagal');
    }

    public function test_valid_customer_form_saves_and_flashes_success_feedback(): void
    {
        $this->actingAs($this->owner)
            ->post(route('customers.store'), [
                'name' => 'Pelanggan Uji',
                'phone' => '081200000001',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('customers', ['name' => 'Pelanggan Uji']);

        // Pesan sukses harus tersedia untuk komponen feedback di halaman berikutnya.
        $this->actingAs($this->owner)
            ->get(route('customers.index'))
            ->assertOk()
            ->assertSee('feedback', false);
    }
}
