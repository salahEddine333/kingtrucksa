<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read the JSON file
        $jsonPath = database_path('seeders/data/dndn-cities.json');

        if (!File::exists($jsonPath)) {
            $this->command->error('Cities JSON file not found at: ' . $jsonPath);
            return;
        }

        $jsonContent = File::get($jsonPath);
        $cities = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command->error('Invalid JSON format in cities file');
            return;
        }

        // Prepare data for insertion
        $citiesData = [];
        foreach ($cities as $city) {
            $citiesData[] = [
                'bayan_id' => $city['id'],
                'ar_name' => $city['ar_name'],
                'en_name' => $city['en_name'],
                'country_code' => $city['country_code'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert data in chunks for better performance
        $chunks = array_chunk($citiesData, 100);

        //DB::table('cities')->truncate(); // Clear existing data

        foreach ($chunks as $chunk) {
            DB::table('cities')->insert($chunk);
        }

        $this->command->info('Successfully seeded ' . count($citiesData) . ' cities');
    }
}
