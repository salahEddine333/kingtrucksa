<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlateType;
use Illuminate\Support\Facades\DB;

class HttpStatusCodesTableSeeder extends Seeder
{
    public function run()
    {
        $httpStatuses = [
            ['code' => 200, 'description' => 'OK'],
            ['code' => 401, 'description' => 'User is not Authenticated'],
            ['code' => 409, 'description' => 'The transportation entity must have a valid transport license NAQL Platform'],
            ['code' => 400, 'description' => 'Waybill not found / Invalid input'],
            ['code' => 400, 'description' => 'Not found'],
        ];

        foreach ($httpStatuses as $status) {
            DB::table('http_status_codes')->insert($status);
        }
    }
}
