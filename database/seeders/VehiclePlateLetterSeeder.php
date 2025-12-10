<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehiclePlateLetter;

class VehiclePlateLetterSeeder extends Seeder
{
    public function run()
    {
        $letters = ['أ', 'ب', 'ت', 'ث', 'ج', 'ح', 'خ', 'د', 'ذ', 'ر', 'ز', 'س', 'ش', 'ص', 'ض', 'ط', 'ظ', 'ع', 'غ', 'ف', 'ق', 'ك', 'ل', 'م', 'ن', 'ه', 'و', 'ي'];

        foreach ($letters as $letter) {
            VehiclePlateLetter::create(['name_ar' => $letter]);
        }
    }
}
