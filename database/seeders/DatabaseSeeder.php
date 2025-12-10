<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PlateTypesTableSeeder::class,
            /*GoodTypeSeeder::class,*/
            GoodTypesApiSeeder::class,
            StatusesTableSeeder::class,
            DocPaymentMethodSeeder::class,
            PaymentMethodSeeder::class,
            ItemUnitSeeder::class,
            CancelStatusesTableSeeder::class,
            HttpStatusCodesTableSeeder::class,
            PlanSeeder::class,
            CountryCodeSeeder::class,
            /*PlateTypeSeeder::class,*/
            VehiclePlateLetterSeeder::class,
            /*UserSeeder::class,
            DriverSeeder::class,
            VehicleSeeder::class,*/
        ]);
    }
}
