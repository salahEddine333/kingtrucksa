<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ApplicationContextFileService
{
    private ApplicationContextService $contextService;

    public function __construct(ApplicationContextService $contextService)
    {
        $this->contextService = $contextService;
    }

    public function generateContextFile(string $language = 'en'): ?string
    {
        try {
            $context = $this->contextService->getApplicationContext($language);

            $filename = 'context-' . $language . '-' . now()->timestamp . '.txt';
            $path = 'chat-context/' . now()->format('Y/m/d') . '/' . $filename;

            Storage::disk('local')->put($path, $context);

            Log::info('Context file generated', [
                'path' => $path,
                'language' => $language,
            ]);

            return $path;
        } catch (\Exception $e) {
            Log::error('Error generating context file', [
                'error' => $e->getMessage(),
                'language' => $language,
            ]);
            return null;
        }
    }

    public function getContextContent(string $language = 'en'): string
    {
        return $this->contextService->getApplicationContext($language);
    }

    public function cleanupContextFile(string $filePath): bool
    {
        try {
            if (Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
                return true;
            }
            return true;
        } catch (\Exception $e) {
            Log::warning('Failed to cleanup context file', [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function buildTripCreationGuide(string $language = 'en'): string
    {
        $guides = [
            'en' => <<<'GUIDE'
=== TRIP CREATION GUIDE ===

You can create trips in two ways:

METHOD 1: Upload a File
- Click the file upload button
- Select a document containing trip information (PDF, Image, Excel, Word)
- The AI will extract the trip details automatically
- Review the extracted data
- Confirm to create the trip

METHOD 2: Describe Trip Details in Text
You can describe trip details like this:

"Create a trip with:
- Vehicle plate: ABC123
- Driver name: Ahmed Salem
- Dates: from 2024-01-15 to 2024-01-20
- Route: From Riyadh to Jeddah
- Cargo: Electronics (5 boxes, 50kg)
- Recipient: ABC Company"

REQUIRED INFORMATION:
- Vehicle plate number or vehicle ID
- Driver name and phone
- Pickup and delivery dates
- Sender and recipient information
- Cargo type and quantity

SUPPORTED FILE FORMATS:
- PDF files with trip information
- Images of trip documents
- Excel spreadsheets with trip data
- Word documents with trip details

EXAMPLES:
Example 1 - File Upload:
"I have a transport document. Can you extract the trip info and create the trip?"

Example 2 - Text Request:
"Create a trip from Riyadh to Dammam with driver Ahmed, vehicle ABC123, departing tomorrow for 5 days"

If you encounter any issues, describe what information is missing and I'll help you!
GUIDE,

            'ar' => <<<'GUIDE'
=== دليل إنشاء الرحلة ===

يمكنك إنشاء الرحلات بطريقتين:

الطريقة 1: تحميل ملف
- انقر على زر تحميل الملف
- اختر وثيقة تحتوي على معلومات الرحلة (PDF أو صورة أو Excel أو Word)
- سيقوم الذكاء الاصطناعي باستخراج تفاصيل الرحلة تلقائياً
- تحقق من البيانات المستخرجة
- قم بتأكيد إنشاء الرحلة

الطريقة 2: وصف تفاصيل الرحلة بالنص
يمكنك وصف التفاصيل مثل هذا:

"أنشئ رحلة تتضمن:
- لوحة المركبة: ABC123
- اسم السائق: أحمد سالم
- التواريخ: من 2024-01-15 إلى 2024-01-20
- المسار: من الرياض إلى جدة
- البضائع: إلكترونيات (5 صناديق، 50 كجم)
- المستقبل: شركة ABC"

المعلومات المطلوبة:
- رقم لوحة المركبة أو معرّف المركبة
- اسم السائق وهاتفه
- تواريخ الاستلام والتسليم
- معلومات المرسل والمستقبل
- نوع البضائع والكمية

صيغ الملفات المدعومة:
- ملفات PDF بمعلومات الرحلة
- صور وثائق الرحلة
- جداول Excel ببيانات الرحلة
- وثائق Word بتفاصيل الرحلة

أمثلة:
المثال 1 - تحميل الملف:
"أملك وثيقة نقل. هل يمكنك استخراج معلومات الرحلة وإنشاء الرحلة؟"

المثال 2 - طلب نصي:
"أنشئ رحلة من الرياض إلى الدمام مع السائق أحمد، المركبة ABC123، المغادرة غداً لمدة 5 أيام"

إذا واجهت أي مشاكل، صف المعلومات الناقصة وسأساعدك!
GUIDE,

            'ur' => <<<'GUIDE'
=== سفر تخلیق گائیڈ ===

آپ دو طریقوں سے سفر بنا سکتے ہیں:

طریقہ 1: فائل اپ لوڈ کریں
- فائل اپ لوڈ بٹن پر کلک کریں
- سفر کی معلومات والی دستاویز منتخب کریں (PDF، تصویر، Excel، Word)
- AI خودکار طریقے سے سفر کی تفصیلات نکالے گا
- نکالی گئی معلومات کی جانچ کریں
- سفر بنانے کی تصدیق کریں

طریقہ 2: سفر کی تفصیلات متن میں بیان کریں
آپ تفصیلات اس طرح بیان کر سکتے ہیں:

"ایک سفر بنائیں جس میں:
- گاڑی کی پلیٹ: ABC123
- ڈرائیور کا نام: احمد سالم
- تاریخیں: 2024-01-15 سے 2024-01-20 تک
- راستہ: ریاض سے جدہ تک
- سامان: الیکٹرانکس (5 ڈبے، 50 کلوگرام)
- وصول کننده: ABC کمپنی"

ضروری معلومات:
- گاڑی کی پلیٹ نمبر یا گاڑی کی ID
- ڈرائیور کا نام اور فون
- پک اپ اور ڈیلیوری کی تاریخیں
- بھیجنے والے اور حاصل کننده کی معلومات
- سامان کی قسم اور مقدار

سپورٹ شدہ فائل فارمیٹس:
- سفر کی معلومات والی PDF فائلیں
- سفر کی دستاویزات کی تصویریں
- سفر کی ڈیٹا والی Excel شیٹیں
- سفر کی تفصیلات والی Word دستاویزات

مثالیں:
مثال 1 - فائل اپ لوڈ:
"میرے پاس نقل کی دستاویز ہے۔ کیا آپ سفر کی معلومات نکال سکتے ہیں اور سفر بنا سکتے ہیں؟"

مثال 2 - متن میں درخواست:
"ریاض سے دمام تک احمد ڈرائیور کے ساتھ سفر بنائیں، گاڑی ABC123، کل روانگی 5 دن کے لیے"

اگر آپ کو کوئی مسئلہ آئے تو نقص شدہ معلومات بتائیں اور میں مدد کروں گا!
GUIDE,

            'fa' => <<<'GUIDE'
=== راهنمای ایجاد سفر ===

می‌توانید سفر را به دو روش ایجاد کنید:

روش 1: آپلود فایل
- دکمه آپلود فایل را کلیک کنید
- سندی حاوی اطلاعات سفر را انتخاب کنید (PDF، تصویر، Excel، Word)
- هوش مصنوعی جزئیات سفر را به طور خودکار استخراج می‌کند
- داده‌های استخراج شده را بررسی کنید
- ایجاد سفر را تایید کنید

روش 2: شرح جزئیات سفر به صورت متن
می‌توانید جزئیات را به این صورت شرح دهید:

"یک سفر با موارد زیر ایجاد کنید:
- پلاک خودرو: ABC123
- نام راننده: احمد سالم
- تاریخ‌ها: از 2024-01-15 تا 2024-01-20
- مسیر: از ریاض به جده
- بار: الکترونیکی (5 جعبه، 50 کیلوگرم)
- گیرنده: شرکت ABC"

اطلاعات الزامی:
- شماره پلاک خودرو یا شناسه خودرو
- نام و تلفن راننده
- تاریخ‌های تحویل و دریافت
- اطلاعات فرستنده و گیرنده
- نوع و مقدار بار

قالب‌های فایل پشتیبانی‌شده:
- فایل‌های PDF با اطلاعات سفر
- تصاویر اسناد سفر
- جداول Excel با داده‌های سفر
- اسناد Word با جزئیات سفر

نمونه‌ها:
نمونه 1 - آپلود فایل:
"من یک سند حمل دارم. آیا می‌توانید اطلاعات سفر را استخراج و سفر را ایجاد کنید؟"

نمونه 2 - درخواست متنی:
"سفری از ریاض به دمام با راننده احمد، خودرو ABC123، حرکت فردا برای 5 روز"

اگر با مشکلی روبرو شدید، اطلاعات گمشده را توضیح دهید و من کمک خواهم کرد!
GUIDE,

            'hi' => <<<'GUIDE'
=== यात्रा निर्माण गाइड ===

आप दो तरीकों से यात्रा बना सकते हैं:

विधि 1: फाइल अपलोड करें
- फाइल अपलोड बटन पर क्लिक करें
- यात्रा की जानकारी वाली दस्तावेज़ चुनें (PDF, छवि, Excel, Word)
- AI स्वचालित रूप से यात्रा विवरण निकालेगा
- निकाले गए डेटा की समीक्षा करें
- यात्रा निर्माण की पुष्टि करें

विधि 2: यात्रा विवरण पाठ में वर्णन करें
आप विवरण इस तरह वर्णित कर सकते हैं:

"एक यात्रा बनाएं:
- वाहन प्लेट: ABC123
- चालक का नाम: अहमद सलेम
- तारीखें: 2024-01-15 से 2024-01-20 तक
- मार्ग: रियाद से जेद्दाह तक
- सामान: इलेक्ट्रॉनिक्स (5 बॉक्स, 50 किग्रा)
- प्राप्तकर्ता: ABC कंपनी"

आवश्यक जानकारी:
- वाहन प्लेट संख्या या वाहन ID
- चालक का नाम और फोन
- पिकअप और डिलीवरी की तारीखें
- भेजने वाले और प्राप्तकर्ता की जानकारी
- सामान का प्रकार और मात्रा

समर्थित फाइल प्रारूप:
- यात्रा जानकारी वाली PDF फाइलें
- यात्रा दस्तावेज़ों की छवियां
- यात्रा डेटा वाली Excel शीट
- यात्रा विवरण वाली Word दस्तावेज़ें

उदाहरण:
उदाहरण 1 - फाइल अपलोड:
"मेरे पास परिवहन दस्तावेज़ है। क्या आप यात्रा की जानकारी निकाल सकते हैं और यात्रा बना सकते हैं?"

उदाहरण 2 - पाठ अनुरोध:
"रियाद से दम्मम तक चालक अहमद के साथ यात्रा बनाएं, वाहन ABC123, कल के लिए 5 दिन"

यदि आपको कोई समस्या आए तो लापता जानकारी का वर्णन करें और मैं मदद करूंगा!
GUIDE,
        ];

        return $guides[$language] ?? $guides['en'];
    }
}
