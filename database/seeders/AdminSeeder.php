<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::firstOrCreate(
            ['code' => 'LDKDEMO'],
            [
                'name' => 'Laundryku Demo',
                'phone' => '081234567890',
                'address' => 'Alamat usaha Laundryku',
                'is_active' => true,
            ]
        );

        $business->update(['is_active' => true]);
        $business->settings()->firstOrCreate([]);

        $branch = Branch::firstOrCreate(
            ['business_id' => $business->id, 'code' => 'UTM'],
            [
                'name' => 'Cabang Utama',
                'phone' => '081234567890',
                'address' => 'Alamat cabang utama',
                'is_active' => true,
            ]
        );

        $branch->update(['is_active' => true]);
        $branch->settings()->firstOrCreate([]);

        User::updateOrCreate(
            ['email' => 'admin@laundryku.test'],
            [
                'business_id' => $business->id,
                'branch_id' => null,
                'name' => 'Administrator Laundryku',
                'username' => 'admin',
                'password' => Hash::make('Admin12345!'),
                'role' => 'owner',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
