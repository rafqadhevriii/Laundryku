<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class CashierSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::where('code', 'LDKDEMO')->first();
        if (! $business) {
            throw new RuntimeException('Jalankan AdminSeeder terlebih dahulu untuk membuat usaha dan cabang demo.');
        }

        $branch = Branch::where('business_id', $business->id)
            ->where('code', 'UTM')
            ->first();

        if (! $branch) {
            throw new RuntimeException('Cabang utama belum tersedia. Jalankan AdminSeeder terlebih dahulu.');
        }

        User::updateOrCreate(
            ['email' => 'kasir@laundryku.test'],
            [
                'business_id' => $business->id,
                'branch_id' => $branch->id,
                'name' => 'Kasir Laundryku',
                'username' => 'kasir',
                'password' => Hash::make('Kasir12345!'),
                'role' => 'cashier',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
