<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ItemUnit;

class ItemUnitSeeder extends Seeder
{
    public function run()
    {
        $units = [
            ['id' => 1, 'name_arabic' => 'قطعة', 'name_english' => 'Each'],
            ['id' => 2, 'name_arabic' => 'طن', 'name_english' => 'Ton'],
            ['id' => 3, 'name_arabic' => 'لوح (باليت)', 'name_english' => 'Pallet'],
            ['id' => 4, 'name_arabic' => 'كرتون', 'name_english' => 'Box'],
            ['id' => 5, 'name_arabic' => 'كيلوجرام', 'name_english' => 'KG'],
            ['id' => 6, 'name_arabic' => 'حزمه', 'name_english' => 'Case'],
            ['id' => 7, 'name_arabic' => 'حاويه', 'name_english' => 'Container'],
        ];

        foreach ($units as $unit) {
            ItemUnit::create($unit);
        }
    }
}
