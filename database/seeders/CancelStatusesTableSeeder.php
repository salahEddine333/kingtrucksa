<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlateType;
use Illuminate\Support\Facades\DB;

class CancelStatusesTableSeeder extends Seeder
{
    public function run()
    {
        $cancelStatuses = [
            ['id' => 1, 'name_ar' => 'الغاء وثيقة', 'name_en' => 'waybill cancellation'],
            ['id' => 2, 'name_ar' => 'رفض المستلم استلامها', 'name_en' => 'The recipient refused to receive'],
            ['id' => 3, 'name_ar' => 'تلف البضائع', 'name_en' => 'due to the damage'],
            ['id' => 4, 'name_ar' => 'بسبب سرقة', 'name_en' => 'due to the theft'],
        ];

        foreach ($cancelStatuses as $status) {
            DB::table('cancel_statuses')->insert($status);
        }
    }
}
