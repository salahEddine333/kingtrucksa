<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class GeminiChatService
{
    private string $apiKey;
    private string $apiUrl = 'https://openrouter.ai/api/v1/chat/completions';
    private string $model = 'google/gemini-2.0-flash-exp:free';
    private int $timeout = 30;

    public function __construct()
    {
        $this->apiKey = env('OPENROUTER_API_KEY', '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');
    }

    public function chat(string $userMessage, array $conversationHistory = [], string $language = 'en'): array
    {
        try {
            $systemPrompt = $this->buildSystemPrompt($language);
            $messages = $this->buildMessages($systemPrompt, $userMessage, $conversationHistory);

            $payload = [
                'model' => $this->model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ];

            $response = $this->makeRequest($payload);

            if (!$response['success']) {
                return $response;
            }

            $responseData = $response['data'];

            if (isset($responseData['choices'][0]['message']['content'])) {
                return [
                    'success' => true,
                    'message' => $responseData['choices'][0]['message']['content'],
                    'usage' => $responseData['usage'] ?? null,
                ];
            }

            Log::warning('Unexpected Gemini response format', $responseData);
            return [
                'success' => false,
                'message' => 'Unable to process response from AI service',
                'error' => 'Invalid response format',
            ];

        } catch (\Exception $e) {
            Log::error('Unexpected error in GeminiChatService', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error' => $e->getMessage(),
            ];
        }
    }

    private function makeRequest(array $payload): array
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);

        curl_close($ch);

        if ($curlErrno !== 0) {
            Log::error('cURL Connection Error', [
                'error' => $curlError,
                'errno' => $curlErrno,
            ]);

            return [
                'success' => false,
                'message' => 'Unable to connect to the AI service. Please check your internet connection and try again.',
                'error' => $curlError,
            ];
        }

        if ($httpCode >= 400) {
            Log::error('Gemini API Error', [
                'status' => $httpCode,
                'response' => $response,
            ]);

            return [
                'success' => false,
                'message' => 'Unable to reach the AI service. Please try again later.',
                'error' => $response,
            ];
        }

        $responseData = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('JSON decode error in GeminiChatService', [
                'error' => json_last_error_msg(),
                'response' => $response,
            ]);

            return [
                'success' => false,
                'message' => 'Unable to process response from AI service',
                'error' => 'Invalid JSON response',
            ];
        }

        return [
            'success' => true,
            'data' => $responseData,
        ];
    }

    private function buildSystemPrompt(string $language): string
    {
        $prompts = [
            'en' => 'You are a helpful assistant for King Driver, a professional transportation and logistics management application. You help users with information about the following features: 1) Creating and managing drivers with licenses and contact information, 2) Registering and managing vehicles including different locomotive types, 3) Creating trips and waybills for document management, 4) Managing subscription plans and payment methods, 5) Tracking documents and usage limits, 6) Understanding transportation requirements and regulations. Be helpful, professional, and clear in your explanations. If a user asks about features not related to King Driver, politely redirect them back to the application. Provide step-by-step guidance when needed. Always be respectful and user-friendly.',
            'ar' => 'أنت مساعد مفيد لتطبيق King Driver، وهو تطبيق احترافي لإدارة النقل واللوجستيات. تساعد المستخدمين بالمعلومات حول الميزات التالية: 1) إنشاء وإدارة السائقين برخصهم ومعلومات الاتصال، 2) تسجيل وإدارة المركبات بما في ذلك أنواع الجر المختلفة، 3) إنشاء الرحلات والفواتير لإدارة المستندات، 4) إدارة خطط الاشتراك وطرق الدفع، 5) تتبع المستندات وحدود الاستخدام، 6) فهم متطلبات النقل والأنظمة. كن مفيداً واحترافياً وواضحاً في شروحاتك. إذا طلب المستخدم معلومات عن ميزات غير مرتبطة بـ King Driver، وجهه بلطف إلى التطبيق. قدم إرشادات خطوة بخطوة عند الحاجة. كن دائماً محترماً وودياً.',
            'ur' => 'آپ King Driver کے لیے ایک مددگار معاون ہیں، جو ایک پروفیشنل نقل اور لاجسٹکس مینجمنٹ ایپلیکیشن ہے۔ آپ صارفین کو درج ذیل خصوصیات کے بارے میں معلومات دینے میں مدد کرتے ہیں: 1) ڈرائیوروں کو لائسنس اور رابطہ کی معلومات کے ساتھ بنانا اور منظم کرنا، 2) گاڑیوں کو رجسٹر اور منظم کرنا بشمول مختلف لوکوموٹیو اقسام، 3) رحلات اور ویپل تیار کرنا دستاویز کی تدبیر کے لیے، 4) سبسکرپشن منصوبے اور ادائیگی کے طریقے منظم کرنا، 5) دستاویزات اور استعمال کی حد کو ٹریک کرنا، 6) نقل کی ضروریات اور ضوابط کو سمجھنا۔ مددگار، پروفیشنل اور واضح رہیں۔ اگر صارف King Driver سے متعلق نہ ہو خصوصیات کے بارے میں پوچھے تو انہیں ایپلیکیشن کی طرف ہدایت دیں۔ ضرورت کے وقت مرحلہ وار رہنمائی فراہم کریں۔',
            'fa' => 'شما یک دستیار مفید برای King Driver، یک برنامه مدیریت حمل و نقل و لجستیک حرفه ای هستید. شما به کاربران کمک می کنید تا اطلاعات راجع به ویژگی های زیر را بدانند: 1) ایجاد و مدیریت رانندگان با گواهینامه و اطلاعات تماس، 2) ثبت و مدیریت وسایل نقلیه شامل انواع مختلف لوکوموتیو، 3) ایجاد سفرها و صورتحساب برای مدیریت اسناد، 4) مدیریت پلان های اشتراک و روش های پرداخت، 5) ردیابی اسناد و محدودیت های استفاده، 6) درک الزامات و مقررات حمل و نقل۔ مفید، حرفه ای و شفاف باشید۔ اگر کاربر درباره ویژگی های غیر مرتبط با King Driver بپرسد، او را به نرم افزار هدایت کنید۔ هنگام لزوم راهنمایی مرحله به مرحله ارائه دهید.',
            'hi' => 'आप King Driver के लिए एक सहायक सहयोगी हैं, जो एक पेशेवर परिवहन और लॉजिस्टिक्स प्रबंधन एप्लिकेशन है। आप उपयोगकर्ताओं को निम्नलिखित विशेषताओं के बारे में जानकारी देने में मदद करते हैं: 1) ड्राइवरों को लाइसेंस और संपर्क जानकारी के साथ बनाना और प्रबंधित करना, 2) विभिन्न लोकोमोटिव प्रकारों सहित वाहनों को पंजीकृत और प्रबंधित करना, 3) दस्तावेज़ प्रबंधन के लिए यात्राएं और बिल बनाना, 4) सदस्यता योजनाओं और भुगतान विधियों का प्रबंधन करना, 5) दस्तावेज़ों और उपयोग सीमा को ट्रैक करना, 6) परिवहन आवश्यकताओं और विनियमों को समझना। सहायक, पेशेवर और स्पष्ट रहें। यदि उपयोगकर्ता King Driver से असंबंधित सुविधाओं के बारे में पूछे, तो उन्हें एप्लिकेशन की ओर निर्देशित करें। जब आवश्यक हो तो चरण-दर-चरण मार्गदर्शन प्रदान करें।',
        ];

        return $prompts[$language] ?? $prompts['en'];
    }

    private function buildMessages(string $systemPrompt, string $userMessage, array $conversationHistory): array
    {
        $messages = [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
        ];

        foreach ($conversationHistory as $message) {
            $messages[] = [
                'role' => $message['message_type'] === 'bot' ? 'assistant' : 'user',
                'content' => $message['message_text'],
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        return $messages;
    }
}
