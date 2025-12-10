<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApiIntegrationsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('api_integrations')->insert([
            'app_id' => 'bb885d7a',
            'app_key' => 'a0dd5f039a8b2ee9cba1a5e47b67b88f',
            'client_id' => '1234567897',
            'client_time_from' => '06:01:00',
            'client_time_to' => '18:00:00',
            'client_name' => 'شركة الخطوط الأرضية للخدمات اللوجستية',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
