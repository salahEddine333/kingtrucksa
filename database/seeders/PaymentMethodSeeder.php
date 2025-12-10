<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodTranslation;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $paymentMethods = [
            [
                'code' => 'paymob',
                'name' => 'Paymob',
                'description' => 'Pay securely with credit/debit cards through Paymob',
                'icon' => null,
                'fee_percentage' => 2.9,
                'fee_fixed' => 0,
                'supported_currencies' => ['SAR', 'USD', 'EUR'],
                'configuration' => [],
                'is_active' => true,
                'sort_order' => 1,
                'translations' => [
                    [
                        'locale' => 'en',
                        'name' => 'Paymob',
                        'description' => 'Pay securely with credit/debit cards through Paymob',
                        'instructions' => 'You will be redirected to Paymob secure payment page to complete your payment.',
                    ],
                    [
                        'locale' => 'ar',
                        'name' => 'بايموب',
                        'description' => 'ادفع بأمان باستخدام بطاقات الائتمان/الخصم من خلال بايموب',
                        'instructions' => 'سيتم توجيهك إلى صفحة الدفع الآمنة لبايموب لإكمال عملية الدفع.',
                    ],
                ],
            ],
            [
                'code' => 'paytabs',
                'name' => 'PayTabs',
                'description' => 'Pay with credit/debit cards through PayTabs',
                'icon' => null,
                'fee_percentage' => 2.75,
                'fee_fixed' => 0,
                'supported_currencies' => ['SAR', 'USD', 'AED'],
                'configuration' => [],
                'is_active' => true,
                'sort_order' => 2,
                'translations' => [
                    [
                        'locale' => 'en',
                        'name' => 'PayTabs',
                        'description' => 'Pay with credit/debit cards through PayTabs',
                        'instructions' => 'You will be redirected to PayTabs secure payment gateway.',
                    ],
                    [
                        'locale' => 'ar',
                        'name' => 'بايتابس',
                        'description' => 'ادفع ببطاقات الائتمان/الخصم من خلال بايتابس',
                        'instructions' => 'سيتم توجيهك إلى بوابة الدفع الآمنة لبايتابس.',
                    ],
                ],
            ],
            [
                'code' => 'moyasar',
                'name' => 'Moyasar',
                'description' => 'Saudi payment gateway for local and international cards',
                'icon' => null,
                'fee_percentage' => 2.9,
                'fee_fixed' => 0,
                'supported_currencies' => ['SAR'],
                'configuration' => [],
                'is_active' => true,
                'sort_order' => 3,
                'translations' => [
                    [
                        'locale' => 'en',
                        'name' => 'Moyasar',
                        'description' => 'Saudi payment gateway for local and international cards',
                        'instructions' => 'Pay securely with your credit or debit card through Moyasar.',
                    ],
                    [
                        'locale' => 'ar',
                        'name' => 'ميسر',
                        'description' => 'بوابة دفع سعودية للبطاقات المحلية والدولية',
                        'instructions' => 'ادفع بأمان ببطاقة الائتمان أو الخصم من خلال ميسر.',
                    ],
                ],
            ],
            [
                'code' => 'tap_payments',
                'name' => 'Tap Payments',
                'description' => 'Modern payment solutions for the Middle East',
                'icon' => null,
                'fee_percentage' => 2.75,
                'fee_fixed' => 0,
                'supported_currencies' => ['SAR', 'AED', 'KWD', 'BHD'],
                'configuration' => [],
                'is_active' => true,
                'sort_order' => 4,
                'translations' => [
                    [
                        'locale' => 'en',
                        'name' => 'Tap Payments',
                        'description' => 'Modern payment solutions for the Middle East',
                        'instructions' => 'Complete your payment securely through Tap Payments.',
                    ],
                    [
                        'locale' => 'ar',
                        'name' => 'تاب للمدفوعات',
                        'description' => 'حلول دفع حديثة للشرق الأوسط',
                        'instructions' => 'أكمل دفعتك بأمان من خلال تاب للمدفوعات.',
                    ],
                ],
            ],
            [
                'code' => 'direct_payment',
                'name' => 'Direct Bank Transfer',
                'description' => 'Transfer directly to our bank account',
                'icon' => null,
                'fee_percentage' => 0,
                'fee_fixed' => 0,
                'supported_currencies' => ['SAR'],
                'configuration' => [
                    'bank_name' => 'Al Rajhi Bank',
                    'account_name' => 'Your Company Name',
                    'account_number' => '123456789012',
                    'iban' => 'SA1234567890123456789012',
                    'swift_code' => 'RJHISARI',
                ],
                'is_active' => true,
                'sort_order' => 5,
                'translations' => [
                    [
                        'locale' => 'en',
                        'name' => 'Direct Bank Transfer',
                        'description' => 'Transfer directly to our bank account',
                        'instructions' => 'Transfer the amount to our bank account and submit the transfer details for verification.',
                    ],
                    [
                        'locale' => 'ar',
                        'name' => 'تحويل بنكي مباشر',
                        'description' => 'حول مباشرة إلى حسابنا البنكي',
                        'instructions' => 'حول المبلغ إلى حسابنا البنكي وأرسل تفاصيل التحويل للتحقق.',
                    ],
                ],
            ],
        ];

        foreach ($paymentMethods as $methodData) {
            $translations = $methodData['translations'];
            unset($methodData['translations']);

            $paymentMethod = PaymentMethod::create($methodData);

            foreach ($translations as $translation) {
                PaymentMethodTranslation::create([
                    'payment_method_id' => $paymentMethod->id,
                    'locale' => $translation['locale'],
                    'name' => $translation['name'],
                    'description' => $translation['description'],
                    'instructions' => $translation['instructions'],
                ]);
            }
        }
    }
}
