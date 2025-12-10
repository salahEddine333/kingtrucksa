<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlateType;
use Illuminate\Support\Facades\DB;

class StatusesTableSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            ['id' => 1, 'name_ar' => 'نشطة', 'name_en' => 'Active'],
            ['id' => 2, 'name_ar' => 'ملغية', 'name_en' => 'Canceled'],
            ['id' => 3, 'name_ar' => 'مغلقة', 'name_en' => 'Closed'],
            ['id' => 4, 'name_ar' => 'منتهية', 'name_en' => 'Finished'],
            ['id' => 5, 'name_ar' => 'لم تسلم', 'name_en' => 'Not Delivered'],
            ['id' => 6, 'name_ar' => 'متعدد الحالات', 'name_en' => 'Multi Status'],
        ];

        foreach ($statuses as $status) {
            DB::table('statuses')->insert($status);
        }
    }
}
