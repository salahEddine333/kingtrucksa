<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class MoyasarPaymentModeSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(
            ['key' => 'moyasar_payment_mode'],
            [
                'value' => ['payment'],
                'type' => 'select',
                'group' => 'payment_gateway',
                'label' => 'Moyasar Payment Mode',
                'description' => 'Choose between payment endpoint (direct card payment) or invoice endpoint (payment link)',
                'options' => ['payment' => 'Direct Payment', 'invoice' => 'Invoice Payment Link'],
                'is_active' => true,
                'sort_order' => 0,
            ]
        );
    }
}
