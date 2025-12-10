<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlateType;
use Illuminate\Support\Facades\DB;

class PlateTypesTableSeeder extends Seeder
{
    public function run()
    {
        $plateTypes = [
            ['id' => 2, 'name_ar' => 'نقل عام', 'name_en' => 'Public Transport'],
            ['id' => 3, 'name_ar' => 'نقل خاص', 'name_en' => 'Private Transport'],
            ['id' => 7, 'name_ar' => 'معدات ثقيلة', 'name_en' => 'Heavy Equipment'],
            ['id' => 8, 'name_ar' => 'تصدير', 'name_en' => 'Export'],
            ['id' => 11, 'name_ar' => 'مؤقت', 'name_en' => 'Temporary'],
        ];

        foreach ($plateTypes as $type) {
            DB::table('plate_types')->insert($type);
        }
    }
}
