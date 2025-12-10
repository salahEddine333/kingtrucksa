<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run()
    {
        // Get all drivers
        $drivers = Driver::all();

        // Create vehicles for each driver
        foreach ($drivers as $driver) {
            $vehicleCount = $driver->user->plan->n_docs ?? 1;

            Vehicle::factory()->count($vehicleCount)->create([
                'driver_id' => $driver->id,
                'plate_type_id' => 1, // Default plate type
            ]);
        }
    }
}
