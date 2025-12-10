<?php

return [
    'company' => [
        'name' => env('INVOICE_COMPANY_NAME', config('app.name')),
        'address' => env('INVOICE_COMPANY_ADDRESS', 'Company Address'),
        'city' => env('INVOICE_COMPANY_CITY', 'Riyadh'),
        'country' => env('INVOICE_COMPANY_COUNTRY', 'Saudi Arabia'),
        'phone' => env('INVOICE_COMPANY_PHONE', '+966 XX XXX XXXX'),
        'email' => env('INVOICE_COMPANY_EMAIL', 'info@company.com'),
        'website' => env('INVOICE_COMPANY_WEBSITE', 'www.company.com'),
        'tax_number' => env('INVOICE_COMPANY_TAX_NUMBER', '1234567890'),
        'cr_number' => env('INVOICE_COMPANY_CR_NUMBER', '1010123456'),
    ],
];
