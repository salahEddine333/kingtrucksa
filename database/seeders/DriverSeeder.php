<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run()
    {
        // Get the individual user
        $individualUser = User::where('user_type', 'individual')->first();

        // Create driver for individual user
        Driver::create([
            'name' => $individualUser->name,
            'id_number' => $individualUser->identity_number,
            'version_number' => $individualUser->version_number,
            'driver_phone' => $individualUser->phone,
            'document_number' => 1001,
            'user_id' => $individualUser->id,
        ]);

        // Get company users
        $companyUsers = User::where('user_type', 'company')->get();

        // Create multiple drivers for each company user
        foreach ($companyUsers as $user) {
            $driverCount = $user->plan->n_docs ?? 3;

            Driver::factory()->count($driverCount)->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
