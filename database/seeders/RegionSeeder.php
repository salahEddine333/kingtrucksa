<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run()
    {
        $regions = [
            ['id' => 1, 'name_arabic' => 'منطقة الرياض', 'name_english' => 'Riyadh', 'code' => 'SA'],
            ['id' => 2, 'name_arabic' => 'منطقة مكة المكرمة', 'name_english' => 'Makkah', 'code' => 'SA'],
            ['id' => 3, 'name_arabic' => 'منطقة المدينة المنورة', 'name_english' => 'Madinah', 'code' => 'SA'],
            ['id' => 4, 'name_arabic' => 'منطقة القصيم', 'name_english' => 'Al-Qasim', 'code' => 'SA'],
            ['id' => 5, 'name_arabic' => 'المنطقة الشرقية', 'name_english' => 'Eastern Province', 'code' => 'SA'],
            ['id' => 6, 'name_arabic' => 'منطقة عسير', 'name_english' => 'Aseer', 'code' => 'SA'],
            ['id' => 7, 'name_arabic' => 'منطقة حائل', 'name_english' => 'Hail', 'code' => 'SA'],
            ['id' => 8, 'name_arabic' => 'منطقة تبوك', 'name_english' => 'Tabouk', 'code' => 'SA'],
            ['id' => 9, 'name_arabic' => 'منطقة الباحة', 'name_english' => 'Al-Baha', 'code' => 'SA'],
            ['id' => 10, 'name_arabic' => 'منطقة الحدود الشمالية', 'name_english' => 'Northern Borders', 'code' => 'SA'],
            ['id' => 11, 'name_arabic' => 'منطقة الجوف', 'name_english' => 'Al-Jouf', 'code' => 'SA'],
            ['id' => 12, 'name_arabic' => 'منطقة جازان', 'name_english' => 'Jazan', 'code' => 'SA'],
            ['id' => 13, 'name_arabic' => 'منطقة نجران', 'name_english' => 'Najran', 'code' => 'SA'],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}
