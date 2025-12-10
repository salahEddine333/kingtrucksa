<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GoodTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read the JSON file
        $json = File::get(database_path('seeders/data/good_types.json'));
        $data = json_decode($json, true);

        $goodTypes = $data;

        // We'll use a different approach since bayan_id is not unique
        // Create a mapping of (bayan_id + name_ar combination) to database id for parent relationships
        $uniqueKeyToDbId = [];

        // First pass: Insert records without parents or with null parents
        foreach ($goodTypes as $goodType) {
            $uniqueKey = $goodType['bayan_id'] . '_' . md5($goodType['name_ar']);

            // Skip if we've already processed this exact combination
            if (isset($uniqueKeyToDbId[$uniqueKey])) {
                continue;
            }

            $parentId = null;

            // Check if parent exists and is not null
            if (isset($goodType['parent']) && $goodType['parent'] !== null &&
                isset($goodType['parent']['bayan_id'])) {

                $parentBayanId = $goodType['parent']['bayan_id'];
                $parentNameAr = $goodType['parent']['name_ar'];
                $parentUniqueKey = $parentBayanId . '_' . md5($parentNameAr);

                // If parent hasn't been inserted yet, we'll handle this in second pass
                if (!isset($uniqueKeyToDbId[$parentUniqueKey])) {
                    continue; // Skip for now, handle in second pass
                }

                $parentId = $uniqueKeyToDbId[$parentUniqueKey];
            }

            $id = DB::table('good_types')->insertGetId([
                'bayan_id' => $goodType['bayan_id'],
                'name_en' => $goodType['name_en'],
                'name_ar' => $goodType['name_ar'],
                'name_ur' => $goodType['name_ur'],
                'parent_id' => $parentId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Store the mapping with unique key
            $uniqueKeyToDbId[$uniqueKey] = $id;
        }

        // Second pass: Insert remaining records (those with parents that weren't found in first pass)
        $remainingGoodTypes = [];
        foreach ($goodTypes as $goodType) {
            $uniqueKey = $goodType['bayan_id'] . '_' . md5($goodType['name_ar']);

            // Skip if already inserted
            if (isset($uniqueKeyToDbId[$uniqueKey])) {
                continue;
            }

            $remainingGoodTypes[] = $goodType;
        }

        // Keep processing until all records are inserted
        $maxIterations = 10; // Prevent infinite loop
        $iteration = 0;

        while (!empty($remainingGoodTypes) && $iteration < $maxIterations) {
            $newRemaining = [];

            foreach ($remainingGoodTypes as $goodType) {
                $uniqueKey = $goodType['bayan_id'] . '_' . md5($goodType['name_ar']);

                $parentId = null;
                if (isset($goodType['parent']) && $goodType['parent'] !== null &&
                    isset($goodType['parent']['bayan_id'])) {

                    $parentBayanId = $goodType['parent']['bayan_id'];
                    $parentNameAr = $goodType['parent']['name_ar'];
                    $parentUniqueKey = $parentBayanId . '_' . md5($parentNameAr);

                    // If parent still not found, keep for next iteration
                    if (!isset($uniqueKeyToDbId[$parentUniqueKey])) {
                        $newRemaining[] = $goodType;
                        continue;
                    }

                    $parentId = $uniqueKeyToDbId[$parentUniqueKey];
                }

                $id = DB::table('good_types')->insertGetId([
                    'bayan_id' => $goodType['bayan_id'],
                    'name_en' => $goodType['name_en'],
                    'name_ar' => $goodType['name_ar'],
                    'name_ur' => $goodType['name_ur'],
                    'parent_id' => $parentId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $uniqueKeyToDbId[$uniqueKey] = $id;
            }

            $remainingGoodTypes = $newRemaining;
            $iteration++;
        }

        // If there are still remaining records after max iterations, insert them without parents
        if (!empty($remainingGoodTypes)) {
            foreach ($remainingGoodTypes as $goodType) {
                $uniqueKey = $goodType['bayan_id'] . '_' . md5($goodType['name_ar']);

                if (!isset($uniqueKeyToDbId[$uniqueKey])) {
                    $id = DB::table('good_types')->insertGetId([
                        'bayan_id' => $goodType['bayan_id'],
                        'name_en' => $goodType['name_en'],
                        'name_ar' => $goodType['name_ar'],
                        'name_ur' => $goodType['name_ur'],
                        'parent_id' => null, // Insert without parent
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $uniqueKeyToDbId[$uniqueKey] = $id;
                }
            }
        }

        $this->command->info('Good types seeded successfully!');
        $this->command->info('Total unique records inserted: ' . count($uniqueKeyToDbId));
    }
}
