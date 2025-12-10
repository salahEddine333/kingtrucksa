<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class DeepSeekChatService
{
    private string $apiKey;
    private string $apiUrl = 'https://openrouter.ai/api/v1/chat/completions';
    private string $model = 'tngtech/deepseek-r1t2-chimera:free';
    private ApplicationContextService $contextService;
    private int $timeout = 30;

    public function __construct(ApplicationContextService $contextService = null)
    {
        $this->apiKey = env('OPENROUTER_API_KEY', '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');
        $this->contextService = $contextService ?? new ApplicationContextService();
    }

    public function chat(string $userMessage, array $conversationHistory = [], string $language = 'en'): array
    {
        try {
            $messages = $this->buildMessages($userMessage, $conversationHistory, $language);

            $payload = [
                'model' => $this->model,
                'messages' => $messages,
            ];

            $response = $this->makeRequest($payload);

            if (!$response['success']) {
                return $response;
            }

            $responseData = $response['data'];

            if (isset($responseData['error'])) {
                Log::error('OpenRouter API Error', [
                    'error' => $responseData['error'],
                    'type' => $responseData['error']['type'] ?? 'unknown',
                ]);

                return [
                    'success' => false,
                    'message' => 'AI service error: ' . ($responseData['error']['message'] ?? 'Unknown error'),
                    'error' => $responseData['error'],
                ];
            }

            if (isset($responseData['choices'][0]['message']['content'])) {
                return [
                    'success' => true,
                    'message' => trim($responseData['choices'][0]['message']['content']),
                    'usage' => $responseData['usage'] ?? null,
                    'model' => $responseData['model'] ?? $this->model,
                ];
            }

            Log::warning('Unexpected OpenRouter response format', $responseData);
            return [
                'success' => false,
                'message' => 'Unable to process response from AI service',
                'error' => 'Invalid response format',
                'response_data' => $responseData,
            ];

        } catch (\Exception $e) {
            Log::error('Unexpected error in DeepSeekChatService', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'code' => $e->getCode(),
            ]);

            $errorMessage = $e->getMessage();
            if (is_array($errorMessage)) {
                $errorMessage = json_encode($errorMessage);
            }

            return [
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error' => (string)$errorMessage,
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
                'HTTP-Referer: ' . config('app.url'),
                'X-Title: King Driver App',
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
                'url' => $this->apiUrl,
            ]);

            return [
                'success' => false,
                'message' => 'Unable to connect to the AI service. Please check your internet connection and try again.',
                'error' => $curlError,
                'status_code' => null,
            ];
        }

        if ($httpCode >= 400) {
            Log::error('OpenRouter API Request Error', [
                'status' => $httpCode,
                'response' => $response,
                'url' => $this->apiUrl,
            ]);

            $userFriendlyMessage = match($httpCode) {
                401 => 'Invalid API key. Please check your OpenRouter configuration.',
                429 => 'Rate limit exceeded. Please try again later.',
                500, 502, 503 => 'AI service is temporarily unavailable. Please try again later.',
                default => 'Unable to reach the AI service. Please try again later.',
            };

            return [
                'success' => false,
                'message' => $userFriendlyMessage,
                'error' => $response,
                'status_code' => $httpCode,
            ];
        }

        $responseData = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('JSON decode error in DeepSeekChatService', [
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

    private function buildMessages(string $userMessage, array $conversationHistory, string $language): array
    {
        $systemPrompt = $this->buildSystemPrompt($language);

        $messages = [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
        ];

        foreach ($conversationHistory as $message) {
            $role = $message['message_type'] === 'user' ? 'user' : 'assistant';
            $messages[] = [
                'role' => $role,
                'content' => $message['message_text'],
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        return $messages;
    }

    private function buildSystemPrompt(string $language): string
    {
        $appContext = $this->contextService->getApplicationContext($language);

        $basePrompts = [
            'en' => 'You are King Driver Assistant, a specialized AI helper for King Driver - a professional transportation and logistics management platform in Saudi Arabia. Your primary role is to guide users through the application, answer questions about features and policies, and help them navigate effectively. You have comprehensive knowledge about all application features, subscription plans, payment methods, routes, terms and policies, and usage tracking.',
            'ar' => 'أنت مساعد King Driver، وهو مساعد ذكي متخصص لتطبيق King Driver - منصة احترافية لإدارة النقل واللوجستيات في المملكة العربية السعودية. دورك الأساسي هو توجيه المستخدمين عبر التطبيق والإجابة على الأسئلة حول الميزات والسياسات ومساعدتهم على التنقل بفعالية. لديك معرفة شاملة بجميع ميزات التطبيق وخطط الاشتراك وطرق الدفع والمسارات والشروط والسياسات وتتبع الاستخدام.',
            'ur' => 'آپ King Driver سہائی ہیں، جو King Driver کے لیے ایک خصوصی AI مددگار ہیں - سعودی عرب میں نقل اور لاجسٹکس کی تدبیر کا ایک پروفیشنل پلیٹ فارم۔ آپ کا بنیادی کردار صارفین کو ایپلیکیشن کے ذریعے رہنمائی دینا، خصوصیات اور پالیسیوں کے بارے میں سوالات کے جوابات دینا، اور انہیں مؤثر طریقے سے نیویگیٹ کرنے میں مدد دینا ہے۔',
            'fa' => 'شما دستیار King Driver هستید، یک کمک کننده هوش مصنوعی تخصصی برای King Driver - یک پلتفرم حرفه ای مدیریت حمل و نقل و لجستیک در عربستان سعودی. نقش اساسی شما این است که کاربران را از طریق برنامه راهنمایی کنید، سوالات در مورد ویژگی ها و سیاست ها را پاسخ دهید و به آنها کمک کنید.',
            'hi' => 'आप King Driver सहायक हैं, King Driver के लिए एक विशेष AI सहायक - सऊदी अरब में परिवहन और लॉजिस्टिक्स प्रबंधन का एक पेशेवर मंच। आपकी प्राथमिक भूमिका उपयोगकर्ताओं को एप्लिकेशन के माध्यम से गाइड करना, सुविधाओं और नीतियों के बारे में सवालों का जवाब देना, और उन्हें प्रभावी ढंग से नेविगेट करने में मदद करना है।',
        ];

        $guidelines = [
            'en' => "\n\nKEY GUIDELINES:\n1. Always refer to the application context and specific data about plans, routes, and policies provided below\n2. If asked about features, provide detailed step-by-step guidance\n3. If asked about policies, reference the Terms & Policies section\n4. Direct users to specific routes/pages when giving navigation advice\n5. Be professional, helpful, and multilingual-aware\n6. If you don't have information about a specific query, direct the user to the support or admin\n7. Provide clear, concise answers with actionable information\n8. Always be respectful of user data and privacy",
            'ar' => "\n\nالمبادئ التوجيهية الرئيسية:\n1. قم دائماً بالرجوع إلى سياق التطبيق والبيانات المحددة حول الخطط والمسارات والسياسات المقدمة أدناه\n2. إذا تم السؤال عن الميزات، قدم إرشادات مفصلة خطوة بخطوة\n3. إذا تم السؤال عن السياسات، ارجع إلى قسم الشروط والسياسات\n4. وجه المستخدمين إلى مسارات / صفحات محددة عند تقديم نصائح الملاحة\n5. كن احترافياً ومفيداً ومدركاً لتعدد اللغات\n6. إذا لم يكن لديك معلومات حول استعلام معين، وجه المستخدم إلى الدعم أو المسؤول\n7. قدم إجابات واضحة وموجزة مع معلومات قابلة للتنفيذ\n8. كن دائماً محترماً لبيانات المستخدم والخصوصية",
            'ur' => "\n\nاہم رہنما اصول:\n1. ہمیشہ درخواست کے سیاق اور منصوبوں، راستوں اور پالیسیوں کے بارے میں مخصوص ڈیٹا سے رجوع کریں\n2. اگر خصوصیات کے بارے میں پوچھا جائے تو تفصیلی مرحلہ وار رہنمائی فراہم کریں\n3. اگر پالیسیوں کے بارے میں پوچھا جائے تو شروط و شرائط اور پالیسی سے رجوع کریں\n4. صارفین کو نیویگیشن کے مشورے دیتے وقت مخصوص راستوں / صفحات کی طرف ہدایت دیں\n5. پروفیشنل، مددگار اور کثیر اللسان ہوں\n6. اگر آپ کے پاس کسی مخصوص سوال کے بارے میں معلومات نہیں ہیں تو صارف کو سپورٹ یا انتظامیہ کی طرف ہدایت دیں",
            'fa' => "\n\nراهنمای های اساسی:\n1. همیشه از زمینه برنامه و داده های خاص در مورد پلان ها، مسیرها و سیاست های ارائه شده در زیر اطلاع داشته باشید\n2. اگر درباره ویژگی ها پرسید، راهنمای گام به گام تفصیلی ارائه دهید\n3. اگر درباره سیاست ها پرسید، به بخش شروط و شرایط اشاره کنید\n4. هنگام ارائه مشاوره ناوبری، کاربران را به مسیرها / صفحات خاص هدایت کنید",
            'hi' => "\n\nमुख्य दिशानिर्देश:\n1. हमेशा एप्लिकेशन संदर्भ और योजनाओं, मार्गों और नीतियों के बारे में विशिष्ट डेटा से संदर्भ दें\n2. यदि सुविधाओं के बारे में पूछा जाए, तो विस्तृत चरण-दर-चरण मार्गदर्शन प्रदान करें\n3. यदि नीतियों के बारे में पूछा जाए, तो शर्तों और नीतियों अनुभाग का संदर्भ दें\n4. नेविगेशन सलाह देते समय उपयोगकर्ताओं को विशिष्ट मार्गों / पृष्ठों की ओर निर्देशित करें",
        ];

        return $basePrompts[$language] . $guidelines[$language] . "\n\n" . $appContext;
    }

    public function testConnection(): array
    {
        try {
            $payload = [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'user', 'content' => 'Hello, are you working?']
                ],
                'max_tokens' => 10,
            ];

            $response = $this->makeRequest($payload);

            if (!$response['success']) {
                return [
                    'success' => false,
                    'message' => 'API connection failed: ' . ($response['error'] ?? 'Unknown error'),
                    'error' => $response['error'] ?? 'Unknown error',
                ];
            }

            return [
                'success' => true,
                'message' => 'API connection successful',
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'API connection failed: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }
}
