<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\TermsPolicy;
use App\Models\PaymentMethod;
use App\Models\VehicleLocomotiveType;
use App\Models\GoodType;
use Illuminate\Support\Facades\Cache;

class ApplicationContextService
{
    public function getApplicationContext(string $language = 'en'): string
    {
        return Cache::remember("app_context_{$language}", 3600, function () use ($language) {
            return $this->buildApplicationContext($language);
        });
    }

    private function buildApplicationContext(string $language): string
    {
        $activeSubscriptionPlans = $this->getSubscriptionPlans();
        $paymentMethods = $this->getPaymentMethods();
        $termsAndPolicies = $this->getTermsAndPolicies($language);
        $features = $this->getApplicationFeatures($language);
        $routes = $this->getApplicationRoutes($language);

        $context = "King Driver Application Context:\n\n";
        $context .= "=== ACTIVE SUBSCRIPTION PLANS ===\n";
        $context .= $activeSubscriptionPlans . "\n\n";

        $context .= "=== PAYMENT METHODS ===\n";
        $context .= $paymentMethods . "\n\n";

        $context .= "=== KEY TERMS & POLICIES ===\n";
        $context .= $termsAndPolicies . "\n\n";

        $context .= "=== APPLICATION FEATURES ===\n";
        $context .= $features . "\n\n";

        $context .= "=== NAVIGATION ROUTES ===\n";
        $context .= $routes . "\n";

        return $context;
    }

    private function getSubscriptionPlans(): string
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();

        if ($plans->isEmpty()) {
            return "No active subscription plans available.";
        }

        $context = "Available subscription plans:\n";
        foreach ($plans as $plan) {
            $context .= "- {$plan->name}: {$plan->description} (Price: {$plan->price})\n";
            if ($plan->features) {
                $featuresStr = is_array($plan->features) ? implode(', ', $plan->features) : (string)$plan->features;
                $context .= "  Features: {$featuresStr}\n";
            }
        }

        return $context;
    }

    private function getPaymentMethods(): string
    {
        $methods = PaymentMethod::where('is_active', true)->get();

        if ($methods->isEmpty()) {
            return "No active payment methods available.";
        }

        $context = "Available payment methods:\n";
        foreach ($methods as $method) {
            $context .= "- {$method->name}\n";
        }

        return $context;
    }

    private function getTermsAndPolicies(string $language): string
    {
        $policy = TermsPolicy::where('is_active', true)
            ->first();

        if (!$policy) {
            return "For general information about terms and policies, visit the Terms & Policy page.";
        }

        $summaryPoints = [
            'en' => "- Service: Electronic transport document issuance via Bayan platform integration\n- User Responsibility: Full accuracy and legality of entered data\n- Refund Policy: 48-hour refund period after payment\n- Data Protection: User data protected under Saudi PDPL\n- Liability: Platform not responsible for cargo damage or government violations from user errors",
            'ar' => "- الخدمة: إصدار وثائق النقل الإلكترونية عبر ربط منصة بيان\n- مسؤولية المستخدم: دقة وشرعية البيانات المدخلة\n- سياسة الاسترجاع: فترة استرجاع 48 ساعة بعد الدفع\n- حماية البيانات: حماية بيانات المستخدم بموجب PDPL السعودي\n- المسؤولية: عدم تحمل المنصة مسؤولية تلف البضائع أو انتهاكات حكومية من أخطاء المستخدم",
            'ur' => "- خدمت: الیکٹرانک ٹرانسپورٹ دستاویزات کا اصدار بیان پلیٹ فارم انضمام کے ذریعے\n- صارف کی ذمہ داری: داخل کیے گئے ڈیٹا کی مکمل درستگی اور قانونیت\n- واپسی کی پالیسی: ادائیگی کے بعد 48 گھنٹے کی واپسی کی مدت\n- ڈیٹا تحفظ: سعودی PDPL کے تحت صارف کے ڈیٹا کی حفاظت\n- ذمہ داری: صارف کی غلطیوں سے سامان کے نقصان یا حکومتی خلاف ورزیوں کے لیے پلیٹ فارم کی ذمہ داری نہیں",
            'fa' => "- خدمت: صدور سند حمل الکترونیکی از طریق یکپارچگی پلتفرم بیان\n- مسئولیت کاربر: دقت و قانونی بودن اطلاعات وارد شده\n- سیاست بازپرداخت: دوره بازپرداخت 48 ساعت پس از پرداخت\n- حفاظت از اطلاعات: حفاظت اطلاعات کاربر تحت PDPL عربستان سعودی\n- مسئولیت: عدم مسئولیت پلتفرم برای خسارت بار یا نقض دولتی ناشی از اشتباهات کاربر",
            'hi' => "- सेवा: बयान प्लेटफॉर्म एकीकरण के माध्यम से इलेक्ट्रॉनिक परिवहन दस्तावेज जारी करना\n- उपयोगकर्ता की जिम्मेदारी: दर्ज किए गए डेटा की पूर्ण सटीकता और वैधता\n- धनवापसी नीति: भुगतान के बाद 48 घंटे की धनवापसी अवधि\n- डेटा संरक्षण: सऊदी PDPL के तहत उपयोगकर्ता डेटा संरक्षण\n- देयता: उपयोगकर्ता की त्रुटियों से कार्गो क्षति या सरकारी उल्लंघन के लिए प्लेटफॉर्म की जिम्मेदारी नहीं",
        ];

        return $summaryPoints[$language] ?? $summaryPoints['en'];
    }

    private function getApplicationFeatures(string $language): string
    {
        $features = [
            'en' => "1. Driver Management: Create and manage drivers with licenses, contact information, and status tracking. Enable/disable drivers as needed.\n\n2. Vehicle Management: Register and manage vehicles with different locomotive types, plate information, and detailed specifications.\n\n3. Trip Creation: Create trips with complete route information, assign vehicles and drivers, and generate transport documents.\n\n4. Waybill Management: Issue and manage waybills with item listings, quantities, good types, and destination information. Cancel or close waybills as needed.\n\n5. Subscription Plans: Browse and subscribe to different plans with varying document quotas and features. Upgrade or downgrade subscriptions.\n\n6. Payment Methods: Multiple payment options including direct payment confirmation and external payment gateway integration.\n\n7. Transaction History: Track all transactions with detailed invoices, payment status, and retry options.\n\n8. Document Usage Tracking: Monitor document usage against subscription limits. View detailed usage reports.\n\n9. Language Support: Full support for English, Arabic, Urdu, Farsi, and Hindi languages.\n\n10. Admin Dashboard: Administrative tools for managing users, drivers, vehicles, plans, and payment methods.",

            'ar' => "1. إدارة السائقين: إنشاء وإدارة السائقين برخصهم ومعلومات الاتصال وتتبع الحالة. تفعيل أو تعطيل السائقين حسب الحاجة.\n\n2. إدارة المركبات: تسجيل وإدارة المركبات بأنواع جر مختلفة ومعلومات الرقم ومواصفات مفصلة.\n\n3. إنشاء الرحلات: إنشاء رحلات برعلومات المسار الكاملة وتعيين المركبات والسائقين وإصدار وثائق النقل.\n\n4. إدارة الفواتير: إصدار وإدارة الفواتير مع قوائم العناصر والكميات وأنواع البضائع ومعلومات الوجهة. إلغاء أو إغلاق الفواتير حسب الحاجة.\n\n5. خطط الاشتراك: استعراض والاشتراك في خطط مختلفة بحصص وثائق وميزات متفاوتة. ترقية أو خفض الاشتراكات.\n\n6. طرق الدفع: خيارات دفع متعددة تشمل تأكيد الدفع المباشر وتكامل بوابة الدفع الخارجية.\n\n7. سجل المعاملات: تتبع جميع المعاملات برفاتير مفصلة وحالة الدفع وخيارات إعادة المحاولة.\n\n8. تتبع استخدام المستندات: مراقبة استخدام المستندات مقابل حدود الاشتراك. عرض تقارير استخدام مفصلة.\n\n9. دعم اللغات: دعم كامل للغات الإنجليزية والعربية والأردية والفارسية والهندية.\n\n10. لوحة تحكم المسؤول: أدوات إدارية لإدارة المستخدمين والسائقين والمركبات والخطط وطرق الدفع.",

            'ur' => "1. ڈرائیور کی تدبیر: ڈرائیوروں کو رخصتوں اور رابطہ کی معلومات کے ساتھ بنائیں اور منظم کریں۔ ضرورت کے مطابق ڈرائیوروں کو فعال یا غیر فعال کریں۔\n\n2. گاڑی کی تدبیر: گاڑیوں کو مختلف لوکوموٹیو اقسام کے ساتھ رجسٹر اور منظم کریں۔\n\n3. رحلہ کی تخلیق: مکمل راستے کی معلومات کے ساتھ رحلے بنائیں، گاڑیوں اور ڈرائیوروں کو تفویض کریں۔\n\n4. ویپل کی تدبیر: ویپل جاری اور منظم کریں۔\n\n5. رکنیت منصوبے: مختلف منصوبوں میں سبسکرائب کریں۔\n\n6. ادائیگی کے طریقے: متعدد ادائیگی کے اختیارات۔\n\n7. ٹرانزیکشن کی تاریخ: تمام ٹرانزیکشنز کو ٹریک کریں۔\n\n8. دستاویزات کی استعمال کی تتبع: دستاویزات کی استعمال کی نگرانی کریں۔\n\n9. متعدد لسانی: انگریزی، عربی، اردو، فارسی اور ہندی کی مکمل حمایت۔\n\n10. منتظم ڈیش بورڈ: انتظامی اوزار۔",

            'fa' => "1. مدیریت راننده: ایجاد و مدیریت رانندگان با گواهینامه و اطلاعات تماس.\n\n2. مدیریت وسایل نقلیه: ثبت و مدیریت وسایل نقلیه با انواع مختلف لوکوموتیو.\n\n3. ایجاد سفرها: ایجاد سفرها با اطلاعات کامل مسیر.\n\n4. مدیریت صورتحساب: صدور و مدیریت صورتحساب.\n\n5. پلان های اشتراک: مرور و اشتراک در پلان های مختلف.\n\n6. روش های پرداخت: گزینه های پرداخت متعدد.\n\n7. تاریخچه معاملات: ردیابی تمام معاملات.\n\n8. ردیابی استفاده از اسناد: نظارت بر استفاده از اسناد.\n\n9. پشتیبانی چندزبانی: پشتیبانی کامل برای پنج زبان.\n\n10. داشبورد مدیریت: ابزارهای اداری.",

            'hi' => "1. ड्राइवर प्रबंधन: लाइसेंस और संपर्क जानकारी के साथ ड्राइवरों को बनाएं और प्रबंधित करें।\n\n2. वाहन प्रबंधन: विभिन्न लोकोमोटिव प्रकारों के साथ वाहनों को पंजीकृत और प्रबंधित करें।\n\n3. यात्रा निर्माण: संपूर्ण मार्ग जानकारी के साथ यात्राएं बनाएं।\n\n4. वेबिल प्रबंधन: वेबिल जारी और प्रबंधित करें।\n\n5. सदस्यता योजनाएं: विभिन्न योजनाओं में सदस्यता लें।\n\n6. भुगतान विधियां: कई भुगतान विकल्प।\n\n7. लेनदेन इतिहास: सभी लेनदेन को ट्रैक करें।\n\n8. दस्तावेज़ उपयोग ट्रैकिंग: दस्तावेज़ उपयोग की निगरानी करें।\n\n9. बहुभाषी समर्थन: पांच भाषाओं के लिए पूर्ण समर्थन।\n\n10. प्रशासन डैशबोर्ड: प्रशासनिक उपकरण।",
        ];

        return $features[$language] ?? $features['en'];
    }

    private function getApplicationRoutes(string $language): string
    {
        $routes = [
            'en' => "USER ROUTES:\n- /dashboard: Main user dashboard\n- /profile: User profile view\n- /profile/edit: Edit user profile\n- /vehicles: Manage vehicles\n- /vehicles/create: Register new vehicle\n- /drivers: Manage drivers\n- /drivers/create: Register new driver\n- /trips: View and manage trips\n- /trips/create: Create new trip\n- /waybills: View and manage waybills\n- /waybills/create: Create new waybill\n- /subscriptions: View subscription plans\n- /subscriptions/my-subscription: View current subscription\n- /transactions: View transaction history\n- /terms-and-policy: View terms and policies\n\nAUTHENTICATION ROUTES:\n- /login: User login\n- /register: New user registration\n- /verify-phone: Phone verification\n- /password/send-otp: Request password reset OTP\n- /password/reset-with-otp: Reset password with OTP\n\nCHAT ROUTES:\n- /chat/session: Create new chat session\n- /chat/sessions: Get all chat sessions\n- /chat/session/{id}: Load specific session\n- /chat/message: Send chat message\n\nADMIN ROUTES:\n- /admin/dashboard: Admin dashboard\n- /admin/users: Manage users\n- /admin/drivers: Manage drivers\n- /admin/vehicles: Manage vehicles\n- /admin/plans: Manage subscription plans\n- /admin/subscriptions: Manage subscriptions\n- /admin/payment-methods: Manage payment methods\n- /admin/transactions: View transactions\n- /admin/terms-policies: Manage terms and policies\n- /admin/settings: Application settings",

            'ar' => "مسارات المستخدم:\n- /dashboard: لوحة تحكم المستخدم الرئيسية\n- /profile: عرض ملف المستخدم\n- /vehicles: إدارة المركبات\n- /drivers: إدارة السائقين\n- /trips: عرض وإدارة الرحلات\n- /waybills: عرض وإدارة الفواتير\n- /subscriptions: عرض خطط الاشتراك\n- /transactions: عرض سجل المعاملات\n\nمسارات المصادقة:\n- /login: تسجيل المستخدم\n- /register: تسجيل مستخدم جديد\n- /verify-phone: تحقق من الهاتف\n\nمسارات الدردشة:\n- /chat/session: إنشاء جلسة دردشة جديدة\n- /chat/sessions: الحصول على جميع جلسات الدردشة\n- /chat/message: إرسال رسالة دردشة",

            'ur' => "صارف کے راستے:\n- /dashboard: صارف ڈیش بورڈ\n- /profile: صارف پروفائل\n- /vehicles: گاڑیاں منظم کریں\n- /drivers: ڈرائیور منظم کریں\n- /trips: رحلے دیکھیں\n- /waybills: ویپل منظم کریں\n- /subscriptions: رکنیت منصوبے دیکھیں\n- /transactions: ٹرانزیکشن ریکارڈ دیکھیں\n\nتصدیق کے راستے:\n- /login: لاگ ان کریں\n- /register: نیا حساب بنائیں\n- /verify-phone: فون کی تصدیق کریں\n\nڈردشے کے راستے:\n- /chat/session: نیا سیشن شروع کریں\n- /chat/sessions: تمام سیشن دیکھیں\n- /chat/message: پیغام بھیجیں",

            'fa' => "مسیرهای کاربر:\n- /dashboard: داشبورد اصلی کاربر\n- /profile: نمایش پروفایل\n- /vehicles: مدیریت وسایل نقلیه\n- /drivers: مدیریت رانندگان\n- /trips: مشاهده سفرها\n- /waybills: مدیریت صورتحساب\n- /subscriptions: مشاهده پلان ها\n- /transactions: مشاهده معاملات\n\nمسیرهای احراز هویت:\n- /login: ورود کاربر\n- /register: ثبت نام\n- /verify-phone: تایید تلفن\n\nمسیرهای چت:\n- /chat/session: شروع جلسه\n- /chat/sessions: مشاهده جلسات\n- /chat/message: ارسال پیام",

            'hi' => "उपयोगकर्ता मार्ग:\n- /dashboard: मुख्य डैशबोर्ड\n- /profile: प्रोफ़ाइल देखें\n- /vehicles: वाहन प्रबंधन\n- /drivers: ड्राइवर प्रबंधन\n- /trips: यात्राएं देखें\n- /waybills: वेबिल प्रबंधन\n- /subscriptions: योजनाएं देखें\n- /transactions: लेनदेन देखें\n\nप्रमाणीकरण मार्ग:\n- /login: लॉगिन करें\n- /register: नया खाता बनाएं\n- /verify-phone: फोन सत्यापित करें\n\nचैट मार्ग:\n- /chat/session: नया सत्र शुरू करें\n- /chat/sessions: सभी सत्र देखें\n- /chat/message: संदेश भेजें",
        ];

        return $routes[$language] ?? $routes['en'];
    }

    public function clearCache(): void
    {
        foreach (['en', 'ar', 'ur', 'fa', 'hi'] as $language) {
            Cache::forget("app_context_{$language}");
        }
    }
}
