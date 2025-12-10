<?php

return [
    'supported_currencies' => ['SAR', 'USD', 'EUR'],
    'moyasar' => [
        'api_url' => env('MOYASAR_API_URL', 'https://api.moyasar.com/v1'),
        'public_key' => env('MOYASAR_PUBLIC_KEY', ''),
        'publishable_key' => env('MOYASAR_PUBLISHABLE_KEY', env('MOYASAR_PUBLIC_KEY', '')),
        'secret_key' => env('MOYASAR_SECRET_KEY', ''),
    ],

    'tap_payments' => [
        'api_url' => env('TAP_API_URL', 'https://api.tap.company/v2'),
        'secret_key' => env('TAP_SECRET_KEY'),
        'publishable_key' => env('TAP_PUBLISHABLE_KEY'),
    ],

    'paymob' => [
        'api_url' => env('PAYMOB_API_URL', 'https://ksa.paymob.com/api'),
        'api_key' => env('PAYMOB_API_KEY'),
        'integration_id' => env('PAYMOB_INTEGRATION_ID'),
        'iframe_id' => env('PAYMOB_IFRAME_ID'),
        'hmac_secret' => env('PAYMOB_HMAC_SECRET'),
        'public_key' => env('PAYMOB_PUBLIC_KEY'),
        'currency' => env('PAYMOB_CURRENCY', 'SAR'),
    ],

    'default_currency' => 'SAR',
];
