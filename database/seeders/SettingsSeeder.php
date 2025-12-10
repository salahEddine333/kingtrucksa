<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Hero Section
            [
                'key' => 'hero_title_1',
                'value' => ['Professional Transport'],
                'type' => 'text',
                'group' => 'hero',
                'label' => 'Hero Title Line 1',
                'description' => 'First line of the hero title',
                'translations' => [
                    'en' => ['label' => 'Hero Title Line 1', 'value' => ['Professional Transport']],
                    'ar' => ['label' => 'عنوان البطل الأول', 'value' => ['النقل المهني']],
                    'hi' => ['label' => 'हीरो टाइटल लाइन 1', 'value' => ['पेशेवर परिवहन']],
                    'fa' => ['label' => 'عنوان قهرمان خط 1', 'value' => ['حمل و نقل حرفه ای']],
                    'ur' => ['label' => 'ہیرو ٹائٹل لائن 1', 'value' => ['پروفیشنل ٹرانسپورٹ']],
                ]
            ],
            [
                'key' => 'hero_title_2',
                'value' => ['Solutions'],
                'type' => 'text',
                'group' => 'hero',
                'label' => 'Hero Title Line 2',
                'description' => 'Second line of the hero title',
                'translations' => [
                    'en' => ['label' => 'Hero Title Line 2', 'value' => ['Solutions']],
                    'ar' => ['label' => 'عنوان البطل الثاني', 'value' => ['الحلول']],
                    'hi' => ['label' => 'हीरो टाइटल लाइन 2', 'value' => ['समाधान']],
                    'fa' => ['label' => 'عنوان قهرمان خط 2', 'value' => ['راه حل ها']],
                    'ur' => ['label' => 'ہیرو ٹائٹل لائن 2', 'value' => ['حلول']],
                ],
            ],
            [
                'key' => 'hero_subtitle',
                'value' => ['Streamline your transportation business with our comprehensive management platform'],
                'type' => 'textarea',
                'group' => 'hero',
                'label' => 'Hero Subtitle',
                'description' => 'Hero section subtitle text',
                'translations' => [
                    'en' => ['label' => 'Hero Subtitle', 'value' => ['Streamline your transportation business with our comprehensive management platform']],
                    'ar' => ['label' => 'العنوان الفرعي للبطل', 'value' => ['قم بتبسيط أعمال النقل الخاصة بك مع منصة الإدارة الشاملة لدينا']],
                    'hi' => ['label' => 'हीरो सबटाइटल', 'value' => ['हमारे व्यापक प्रबंधन प्लेटफॉर्म के साथ अपने परिवहन व्यवसाय को सुव्यवस्थित करें']],
                    'fa' => ['label' => 'زیرعنوان قهرمان', 'value' => ['با پلتفرم مدیریت جامع ما، کسب و کار حمل و نقل خود را ساده کنید']],
                    'ur' => ['label' => 'ہیرو سب ٹائٹل', 'value' => ['ہمارے جامع مینجمنٹ پلیٹ فارم کے ساتھ اپنے ٹرانسپورٹ کاروبار کو آسان بنائیں']],
                ],
            ],

            // Contact Information
            [
                'key' => 'contact_email',
                'value' => ['info@transport-solutions.com'],
                'type' => 'email',
                'group' => 'contact',
                'label' => 'Contact Email',
                'description' => 'Main contact email address',
                'translations' => [
                    'en' => ['label' => 'Contact Email', 'description' => 'Main contact email address'],
                    'ar' => ['label' => 'البريد الإلكتروني للتواصل', 'description' => 'عنوان البريد الإلكتروني الرئيسي للتواصل'],
                    'hi' => ['label' => 'संपर्क ईमेल', 'description' => 'मुख्य संपर्क ईमेल पता'],
                    'fa' => ['label' => 'ایمیل تماس', 'description' => 'آدرس ایمیل تماس اصلی'],
                    'ur' => ['label' => 'رابطہ ای میل', 'description' => 'مرکزی رابطہ ای میل پتہ'],
                ],
            ],
            [
                'key' => 'contact_phone',
                'value' => ['+966 50 123 4567'],
                'type' => 'text',
                'group' => 'contact',
                'label' => 'Contact Phone',
                'description' => 'Main contact phone number',
                'translations' => [
                    'en' => ['label' => 'Contact Phone', 'description' => 'Main contact phone number'],
                    'ar' => ['label' => 'هاتف التواصل', 'description' => 'رقم الهاتف الرئيسي للتواصل'],
                    'hi' => ['label' => 'संपर्क फोन', 'description' => 'मुख्य संपर्क फोन नंबर'],
                    'fa' => ['label' => 'تلفن تماس', 'description' => 'شماره تلفن تماس اصلی'],
                    'ur' => ['label' => 'رابطہ فون', 'description' => 'مرکزی رابطہ فون نمبر'],
                ],
            ],
            [
                'key' => 'contact_address',
                'value' => ['Riyadh, Saudi Arabia'],
                'type' => 'text',
                'group' => 'contact',
                'label' => 'Contact Address',
                'description' => 'Company address',
                'translations' => [
                    'en' => ['label' => 'Contact Address', 'description' => 'Company address'],
                    'ar' => ['label' => 'عنوان التواصل', 'description' => 'عنوان الشركة'],
                    'hi' => ['label' => 'संपर्क पता', 'description' => 'कंपनी का पता'],
                    'fa' => ['label' => 'آدرس تماس', 'description' => 'آدرس شرکت'],
                    'ur' => ['label' => 'رابطہ پتہ', 'description' => 'کمپنی کا پتہ'],
                ],
            ],
            [
                'key' => 'working_hours',
                'value' => ['Sun - Thu: 9:00 AM - 6:00 PM'],
                'type' => 'text',
                'group' => 'contact',
                'label' => 'Working Hours',
                'description' => 'Business working hours',
                'translations' => [
                    'en' => ['label' => 'Working Hours', 'value' => ['Sun - Thu: 9:00 AM - 6:00 PM']],
                    'ar' => ['label' => 'ساعات العمل', 'value' => ['الأحد - الخميس: 9:00 ص - 6:00 م']],
                    'hi' => ['label' => 'कार्य समय', 'value' => ['रवि - गुरु: सुबह 9:00 - शाम 6:00']],
                    'fa' => ['label' => 'ساعات کاری', 'value' => ['یکشنبه - پنجشنبه: 9:00 صبح - 6:00 عصر']],
                    'ur' => ['label' => 'کام کے اوقات', 'value' => ['اتوار - جمعرات: صبح 9:00 - شام 6:00']],
                ],
            ],
            [
                'key' => 'whatsapp_number',
                'value' => ['+966 50 123 4567'],
                'type' => 'text',
                'group' => 'contact',
                'label' => 'WhatsApp Number',
                'description' => 'WhatsApp contact number',
                'translations' => [
                    'en' => ['label' => 'WhatsApp Number', 'description' => 'WhatsApp contact number'],
                    'ar' => ['label' => 'رقم الواتساب', 'description' => 'رقم الواتساب للتواصل'],
                    'hi' => ['label' => 'व्हाट्सएप नंबर', 'description' => 'व्हाट्सएप संपर्क नंबर'],
                    'fa' => ['label' => 'شماره واتساپ', 'description' => 'شماره تماس واتساپ'],
                    'ur' => ['label' => 'واٹس ایپ نمبر', 'description' => 'واٹس ایپ رابطہ نمبر'],
                ],
            ],

            // Privacy Information
            [
                'key' => 'privacy_policy',
                'value' => ['We are committed to protecting your privacy and ensuring the security of your personal information. Our platform uses industry-standard security measures to protect your data.'],
                'type' => 'textarea',
                'group' => 'privacy',
                'label' => 'Privacy Policy',
                'description' => 'Privacy policy content',
                'translations' => [
                    'en' => ['label' => 'Privacy Policy', 'value' => ['We are committed to protecting your privacy and ensuring the security of your personal information. Our platform uses industry-standard security measures to protect your data.']],
                    'ar' => ['label' => 'سياسة الخصوصية', 'value' => ['نحن ملتزمون بحماية خصوصيتك وضمان أمان معلوماتك الشخصية. تستخدم منصتنا تدابير أمنية معيارية في الصناعة لحماية بياناتك.']],
                    'hi' => ['label' => 'गोपनीयता नीति', 'value' => ['हम आपकी गोपनीयता की सुरक्षा और आपकी व्यक्तिगत जानकारी की सुरक्षा सुनिश्चित करने के लिए प्रतिबद्ध हैं। आपके डेटा की सुरक्षा के लिए हमारा प्लेटफॉर्म उद्योग-मानक सुरक्षा उपायों का उपयोग करता है।']],
                    'fa' => ['label' => 'سیاست حفظ حریم خصوصی', 'value' => ['ما متعهد به حفظ حریم خصوصی شما و اطمینان از امنیت اطلاعات شخصی شما هستیم. پلتفرم ما از اقدامات امنیتی استاندارد صنعت برای محافظت از داده های شما استفاده می کند.']],
                    'ur' => ['label' => 'پرائیویسی پالیسی', 'value' => ['ہم آپ کی پرائیویسی کی حفاظت اور آپ کی ذاتی معلومات کی سیکورٹی کو یقینی بنانے کے لیے پرعزم ہیں۔ آپ کے ڈیٹا کی حفاظت کے لیے ہمارا پلیٹ فارم انڈسٹری سٹینڈرڈ سیکورٹی اقدامات استعمال کرتا ہے۔']],
                ],
            ],
            [
                'key' => 'terms_of_service',
                'value' => ['By using our platform, you agree to our terms of service. Please read these terms carefully before using our services.'],
                'type' => 'textarea',
                'group' => 'privacy',
                'label' => 'Terms of Service',
                'description' => 'Terms of service content',
                'translations' => [
                    'en' => ['label' => 'Terms of Service', 'value' => ['By using our platform, you agree to our terms of service. Please read these terms carefully before using our services.']],
                    'ar' => ['label' => 'شروط الخدمة', 'value' => ['باستخدام منصتنا، فإنك توافق على شروط الخدمة الخاصة بنا. يرجى قراءة هذه الشروط بعناية قبل استخدام خدماتنا.']],
                    'hi' => ['label' => 'सेवा की शर्तें', 'value' => ['हमारे प्लेटफॉर्म का उपयोग करके, आप हमारी सेवा की शर्तों से सहमत होते हैं। कृपया हमारी सेवाओं का उपयोग करने से पहले इन शर्तों को ध्यान से पढ़ें।']],
                    'fa' => ['label' => 'شرایط استفاده از خدمات', 'value' => ['با استفاده از پلتفرم ما، شما با شرایط خدمات ما موافقت می کنید. لطفاً قبل از استفاده از خدمات ما، این شرایط را به دقت بخوانید.']],
                    'ur' => ['label' => 'سروس کی شرائط', 'value' => ['ہمارے پلیٹ فارم کو استعمال کرکے، آپ ہماری سروس کی شرائط سے متفق ہوتے ہیں۔ براہ کرم ہماری سروسز استعمال کرنے سے پہلے ان شرائط کو غور سے پڑھیں۔']],
                ],
            ],

            // Features
            [
                'key' => 'total_trips',
                'value' => ['500+'],
                'type' => 'text',
                'group' => 'features',
                'label' => 'Total Trips',
                'description' => 'Number of completed trips',
                'translations' => [
                    'en' => ['label' => 'Total Trips', 'description' => 'Number of completed trips'],
                    'ar' => ['label' => 'إجمالي الرحلات', 'description' => 'عدد الرحلات المكتملة'],
                    'hi' => ['label' => 'कुल यात्राएं', 'description' => 'पूर्ण यात्राओं की संख्या'],
                    'fa' => ['label' => 'کل سفرها', 'description' => 'تعداد سفرهای تکمیل شده'],
                    'ur' => ['label' => 'کل ٹرپس', 'description' => 'مکمل ٹرپس کی تعداد'],
                ],
            ],
            [
                'key' => 'total_waybills',
                'value' => ['1000+'],
                'type' => 'text',
                'group' => 'features',
                'label' => 'Total Waybills',
                'description' => 'Number of processed waybills',
                'translations' => [
                    'en' => ['label' => 'Total Waybills', 'description' => 'Number of processed waybills'],
                    'ar' => ['label' => 'إجمالي البوالص', 'description' => 'عدد البوالص المعالجة'],
                    'hi' => ['label' => 'कुल वेबिल', 'description' => 'प्रोसेस्ड वेबिल की संख्या'],
                    'fa' => ['label' => 'کل بارنامه ها', 'description' => 'تعداد بارنامه های پردازش شده'],
                    'ur' => ['label' => 'کل وے بِلز', 'description' => 'پروسیسڈ وے بِلز کی تعداد'],
                ],
            ],
            [
                'key' => 'total_fleet',
                'value' => ['50+'],
                'type' => 'text',
                'group' => 'features',
                'label' => 'Fleet Size',
                'description' => 'Number of vehicles in fleet',
                'translations' => [
                    'en' => ['label' => 'Fleet Size', 'description' => 'Number of vehicles in fleet'],
                    'ar' => ['label' => 'حجم الأسطول', 'description' => 'عدد المركبات في الأسطول'],
                    'hi' => ['label' => 'बेड़े का आकार', 'description' => 'बेड़े में वाहनों की संख्या'],
                    'fa' => ['label' => 'اندازه ناوگان', 'description' => 'تعداد وسایل نقلیه در ناوگان'],
                    'ur' => ['label' => 'فلیٹ سائز', 'description' => 'فلیٹ میں گاڑیوں کی تعداد'],
                ],
            ],
        ];

        foreach ($settings as $settingData) {
            $setting = Setting::create([
                'key' => $settingData['key'],
                'value' => $settingData['value'],
                'type' => $settingData['type'],
                'group' => $settingData['group'],
                'label' => $settingData['label'],
                'description' => $settingData['description'],
                'is_active' => true,
                'sort_order' => 0,
            ]);

            foreach ($settingData['translations'] as $locale => $translation) {
                $setting->translations()->create([
                    'locale' => $locale,
                    'label' => $translation['label'],
                    'description' => $translation['description'] ?? null,
                    'value' => $translation['value'] ?? null,
                ]);
            }
        }
    }
}
