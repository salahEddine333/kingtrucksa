<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlateType;

class PlateTypeSeeder extends Seeder
{
    public function run()
    {
        $plateTypes = [
            ['name_ar' => 'لوحة خاصة', 'name_en' => 'Private Plate'],
            ['name_ar' => 'لوحة نقل عام', 'name_en' => 'Public Transport Plate'],
            ['name_ar' => 'لوحة تصدير', 'name_en' => 'Export Plate'],
            ['name_ar' => 'لوحة حكومية', 'name_en' => 'Government Plate'],
            ['name_ar' => 'لوحة دبلوماسية', 'name_en' => 'Diplomatic Plate'],
        ];

        foreach ($plateTypes as $type) {
            PlateType::create($type);
        }
    }
}
