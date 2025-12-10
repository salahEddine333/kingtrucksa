<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;
use App\Models\PlanTranslation;

class PlansTableSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'مجاني',
                'slug' => 'free',
                'description' => 'الباقة المجانية الأساسية',
                'n_docs' => 3,
                'max_drivers' => 1,
                'max_vehicles' => 1,
                'is_free' => true,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => 0.00,
                'discount_percentage' => 0,
                'validity_days' => 30,
                'price_per_document' => null,
                'is_enterprise' => false,
                'recommended' => false,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    '3 وثائق مجانية',
                    'سائق واحد',
                    'مركبة واحدة',
                    'صلاحية 30 يوم',
                    'مثالي للبداية'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Free',
                        'description' => 'Basic Free package'
                    ],
                    'ar' => [
                        'name' => 'مجاني',
                        'description' => 'الباقة المجانية الأساسية'
                    ],
                    'fa' => [
                        'name' => 'رایگان',
                        'description' => 'پکیج رایگان پایه'
                    ],
                    'hi' => [
                        'name' => 'मुफ्त',
                        'description' => 'मूल मुफ्त पैकेज'
                    ],
                    'ur' => [
                        'name' => 'مفت',
                        'description' => 'بنیادی مفت پیکیج'
                    ]
                ]
            ],
            [
                'name' => 'بروتزي',
                'slug' => 'bronze',
                'description' => 'باقة بروتزي الأساسية',
                'n_docs' => 10,
                'max_drivers' => null,
                'max_vehicles' => null,
                'is_free' => false,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => 70.00,
                'discount_percentage' => 0,
                'validity_days' => 60,
                'price_per_document' => null,
                'is_enterprise' => false,
                'recommended' => false,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    '10 وثائق',
                    'صلاحية 60 يوم',
                    'سعر ثابت بدون خصم'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Bronze',
                        'description' => 'Basic Bronze package'
                    ],
                    'ar' => [
                        'name' => 'بروتزي',
                        'description' => 'باقة بروتزي الأساسية'
                    ],
                    'fa' => [
                        'name' => 'برنزی',
                        'description' => 'پکیج برنزی پایه'
                    ],
                    'hi' => [
                        'name' => 'कांस्य',
                        'description' => 'मूल कांस्य पैकेज'
                    ],
                    'ur' => [
                        'name' => 'کانسی',
                        'description' => 'بنیادی کانسی پیکیج'
                    ]
                ]
            ],
            [
                'name' => 'فضي',
                'slug' => 'silver',
                'description' => 'باقة فضية متوسطة',
                'n_docs' => 50,
                'max_drivers' => null,
                'max_vehicles' => null,
                'is_free' => false,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => 332.50,
                'discount_percentage' => 5,
                'validity_days' => 90,
                'price_per_document' => null,
                'is_enterprise' => false,
                'recommended' => false,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    '50 وثيقة',
                    'صلاحية 90 يوم',
                    'خصم 5%',
                    'السعر الأصلي: 350 ريال'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Silver',
                        'description' => 'Medium Silver package'
                    ],
                    'ar' => [
                        'name' => 'فضي',
                        'description' => 'باقة فضية متوسطة'
                    ],
                    'fa' => [
                        'name' => 'نقره ای',
                        'description' => 'پکیج نقره ای متوسط'
                    ],
                    'hi' => [
                        'name' => 'चांदी',
                        'description' => 'मध्यम चांदी पैकेज'
                    ],
                    'ur' => [
                        'name' => 'چاندی',
                        'description' => 'درمیانہ چاندی پیکیج'
                    ]
                ]
            ],
            [
                'name' => 'ذهبي',
                'slug' => 'gold',
                'description' => 'باقة ذهبية متقدمة',
                'n_docs' => 150,
                'max_drivers' => null,
                'max_vehicles' => null,
                'is_free' => false,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => 966.00,
                'discount_percentage' => 8,
                'validity_days' => 120,
                'price_per_document' => null,
                'is_enterprise' => false,
                'recommended' => true,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    '150 وثيقة',
                    'صلاحية 120 يوم',
                    'خصم 8%',
                    'السعر الأصلي: 1,050 ريال'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Gold',
                        'description' => 'Advanced Gold package'
                    ],
                    'ar' => [
                        'name' => 'ذهبي',
                        'description' => 'باقة ذهبية متقدمة'
                    ],
                    'fa' => [
                        'name' => 'طلایی',
                        'description' => 'پکیج طلایی پیشرفته'
                    ],
                    'hi' => [
                        'name' => 'सोना',
                        'description' => 'उन्नत सोना पैकेज'
                    ],
                    'ur' => [
                        'name' => 'سونے',
                        'description' => 'اعلی درجے کا سونے کا پیکیج'
                    ]
                ]
            ],
            [
                'name' => 'بلاتيني',
                'slug' => 'platinum',
                'description' => 'باقة بلاتينية احترافية',
                'n_docs' => 300,
                'max_drivers' => null,
                'max_vehicles' => null,
                'is_free' => false,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => 1890.00,
                'discount_percentage' => 10,
                'validity_days' => 180,
                'price_per_document' => null,
                'is_enterprise' => false,
                'recommended' => false,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    '300 وثيقة',
                    'صلاحية 180 يوم',
                    'خصم 10%',
                    'السعر الأصلي: 2,100 ريال'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Platinum',
                        'description' => 'Professional Platinum package'
                    ],
                    'ar' => [
                        'name' => 'بلاتيني',
                        'description' => 'باقة بلاتينية احترافية'
                    ],
                    'fa' => [
                        'name' => 'پلاتینی',
                        'description' => 'پکیج پلاتینی حرفه ای'
                    ],
                    'hi' => [
                        'name' => 'प्लैटिनम',
                        'description' => 'पेशेवर प्लैटिनम पैकेज'
                    ],
                    'ur' => [
                        'name' => 'پلاٹینم',
                        'description' => 'پیشہ ورانہ پلاٹینم پیکیج'
                    ]
                ]
            ],
            [
                'name' => 'ماسي',
                'slug' => 'diamond',
                'description' => 'باقة ماسية شاملة',
                'n_docs' => 600,
                'max_drivers' => null,
                'max_vehicles' => null,
                'is_free' => false,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => 3570.00,
                'discount_percentage' => 15,
                'validity_days' => 365,
                'price_per_document' => null,
                'is_enterprise' => false,
                'recommended' => false,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    '600 وثيقة',
                    'صلاحية 365 يوم',
                    'خصم 15%',
                    'السعر الأصلي: 4,200 ريال'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Diamond',
                        'description' => 'Comprehensive Diamond package'
                    ],
                    'ar' => [
                        'name' => 'ماسي',
                        'description' => 'باقة ماسية شاملة'
                    ],
                    'fa' => [
                        'name' => 'الماس',
                        'description' => 'پکیج الماس جامع'
                    ],
                    'hi' => [
                        'name' => 'हीरा',
                        'description' => 'व्यापक हीरा पैकेज'
                    ],
                    'ur' => [
                        'name' => 'ہیرے',
                        'description' => 'جامع ہیرے کا پیکیج'
                    ]
                ]
            ],
            [
                'name' => 'باقة الشركات',
                'slug' => 'enterprise',
                'description' => 'باقة الشركات المخصصة',
                'n_docs' => 0, // Changed from null to 0 for unlimited documents
                'max_drivers' => null,
                'max_vehicles' => null,
                'is_free' => false,
                'monthly_price' => null,
                'annual_price' => null,
                'lifetime_price' => null,
                'discount_percentage' => null,
                'validity_days' => null,
                'price_per_document' => 2.00,
                'is_enterprise' => true,
                'recommended' => false,
                'is_active' => true,
                'taxes_ids' => null,
                'features' => json_encode([
                    'وثائق غير محدودة',
                    'الدفع شهرياً حسب الاستخدام',
                    '2 ريال لكل وثيقة',
                    'صلاحية مدى الحياة',
                    'مخصص للمنشآت الحاصلة على سجل تجاري',
                    'يشترط ترخيص من هيئة النقل العام'
                ]),
                'translations' => [
                    'en' => [
                        'name' => 'Enterprise Package',
                        'description' => 'Custom Enterprise package'
                    ],
                    'ar' => [
                        'name' => 'باقة الشركات',
                        'description' => 'باقة الشركات المخصصة'
                    ],
                    'fa' => [
                        'name' => 'پکیج سازمانی',
                        'description' => 'پکیج سازمانی سفارشی'
                    ],
                    'hi' => [
                        'name' => 'एंटरप्राइज़ पैकेज',
                        'description' => 'कस्टम एंटरप्राइज़ पैकेज'
                    ],
                    'ur' => [
                        'name' => 'انٹرپرائز پیکیج',
                        'description' => 'کسٹم انٹرپرائز پیکیج'
                    ]
                ]
            ]
        ];

        foreach ($plans as $planData) {
            $translations = $planData['translations'];
            unset($planData['translations']);

            $plan = Plan::create($planData);

            foreach ($translations as $locale => $translationData) {
                PlanTranslation::create([
                    'plan_id' => $plan->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                    'description' => $translationData['description'],
                ]);
            }
        }
    }
}
