<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Individual user
        $individual = User::create([
            'name' => 'Individual User',
            'identity_number' => '1234567890',
            'version_number' => 12,
            'user_type' => 'individual',
            'company_name' => 'Individual User',
            'password' => Hash::make('999999'),
            'phone' => '+966501234567',
            'phone_verified_at' => now(),
            'plan_id' => 1, // Free plan
        ]);

        // Company user
        $company = User::create([
            'name' => 'Company User',
            'identity_number' => '0987654321',
            'version_number' => 11,
            'user_type' => 'company',
            'company_name' => 'Test Company',
            'password' => Hash::make('999999'),
            'phone' => '+966502345678',
            'phone_verified_at' => now(),
            'plan_id' => 2, // Starter plan
        ]);
    }
}
