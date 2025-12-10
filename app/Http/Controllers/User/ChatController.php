<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserChatSession;
use App\Models\UserChatMessage;
use App\Models\MultiAIChatSession;
use App\Models\Trip;
use App\Services\GeminiChatService;
use App\Services\MultiAIChatService;
use App\Services\DeepSeekChatService;
use App\Services\ApplicationContextService;
use App\Services\ApplicationContextFileService;
use App\Services\TripFileProcessorService;
use App\Services\DocumentUsageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    protected $geminiService;
    protected $multiAIChatService;
    protected $deepSeekChatService;
    protected $applicationContextService;
    protected $applicationContextFileService;
    protected $tripFileProcessorService;
    protected $documentUsageService;

    public function __construct(
        GeminiChatService $geminiService,
        MultiAIChatService $multiAIChatService,
        DeepSeekChatService $deepSeekChatService,
        ApplicationContextService $applicationContextService,
        ApplicationContextFileService $applicationContextFileService,
        TripFileProcessorService $tripFileProcessorService,
        DocumentUsageService $documentUsageService
    ) {
        $this->middleware('auth');
        $this->geminiService = $geminiService;
        $this->multiAIChatService = $multiAIChatService;
        $this->deepSeekChatService = $deepSeekChatService;
        $this->applicationContextService = $applicationContextService;
        $this->applicationContextFileService = $applicationContextFileService;
        $this->tripFileProcessorService = $tripFileProcessorService;
        $this->documentUsageService = $documentUsageService;
    }

    public function createSession(Request $request)
    {
        $user = Auth::user();
        $languageCode = $request->input('language_code', 'en');

        $session = UserChatSession::create([
            'user_id' => $user->id,
            'title' => $request->input('title', 'Chat Session - ' . now()->format('M d, Y H:i')),
            'trip_creation_enabled' => true
        ]);

        $welcomeMessage = $this->getWelcomeMessage($languageCode);
        $botWelcome = UserChatMessage::create([
            'user_chat_session_id' => $session->id,
            'user_id' => $user->id,
            'message_text' => $welcomeMessage,
            'message_type' => 'bot',
            'language_code' => $languageCode
        ]);

        return response()->json([
            'success' => true,
            'session' => $session,
            'welcome_message' => $botWelcome
        ]);
    }

    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_chat_session_id' => 'required|exists:user_chat_sessions,id',
            'message_text' => 'required|string|min:1|max:5000',
            'language_code' => 'nullable|string|in:en,ar,ur,fa,hi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $sessionId = $request->input('user_chat_session_id');
        $languageCode = $request->input('language_code', 'en');

        $session = UserChatSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        try {
            $messageText = $request->input('message_text');
            $messageText = is_string($messageText) ? trim($messageText) : '';

            if (empty($messageText)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Message text cannot be empty',
                    'errors' => ['message_text' => ['Message cannot be empty']]
                ], 422);
            }

            $userMessage = UserChatMessage::create([
                'user_chat_session_id' => $session->id,
                'user_id' => $user->id,
                'message_text' => $messageText,
                'message_type' => 'user',
                'language_code' => $languageCode
            ]);

            $conversationHistory = $session->messages()
                ->where('message_type', '<>', 'bot')
                ->orWhere('message_type', '=', 'bot')
                ->get()
                ->map(fn($msg) => [
                    'message_text' => $msg->message_text,
                    'message_type' => $msg->message_type
                ])
                ->toArray();

            $aiResponse = $this->deepSeekChatService->chat(
                $messageText,
                $conversationHistory,
                $languageCode
            );

            if (!$aiResponse['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $aiResponse['message'],
                    'error' => $aiResponse['error'] ?? null
                ], 500);
            }

            $responseText = $aiResponse['message'] ?? '';

            if (empty($responseText)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No assistant message found',
                    'error' => 'AI service returned empty response'
                ], 500);
            }

            $botMessage = UserChatMessage::create([
                'user_chat_session_id' => $session->id,
                'user_id' => $user->id,
                'message_text' => $responseText,
                'message_type' => 'bot',
                'language_code' => $languageCode
            ]);

            if (!$session->title || $session->title === 'Chat Session - ' . now()->format('M d, Y H:i')) {
                $session->update(['title' => substr($messageText, 0, 50) . (strlen($messageText) > 50 ? '...' : '')]);
            }

            return response()->json([
                'success' => true,
                'user_message' => $userMessage,
                'bot_message' => $botMessage
            ]);

        } catch (\Exception $e) {
            Log::error('Error in chat message', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your message',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getSession($sessionId)
    {
        $user = Auth::user();

        $session = UserChatSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $messages = $session->messages()->get();

        return response()->json([
            'success' => true,
            'session' => $session,
            'messages' => $messages
        ]);
    }

    public function getSessions()
    {
        $user = Auth::user();

        $sessions = UserChatSession::where('user_id', $user->id)
            ->with('latestMessage')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'sessions' => $sessions
        ]);
    }

    public function getMessages($sessionId)
    {
        $user = Auth::user();

        $session = UserChatSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $messages = $session->messages()->get();

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    public function deleteSession($sessionId)
    {
        $user = Auth::user();

        $session = UserChatSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $session->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chat session deleted successfully'
        ]);
    }

    public function getWelcomeMessage(string $languageCode = 'en'): string
    {
        $messages = [
            'en' => "Welcome to King Driver Chat Assistant! I'm here to help you with:\n\n- Information about subscription plans and features\n- Payment methods and pricing\n- How to use the application\n- **Creating trips** - I can help you create trips in two ways:\n  1. Upload a file (PDF, image, Excel, Word) with trip information\n  2. Describe trip details in text\n\nWhat can I help you with today?",

            'ar' => "مرحباً بك في مساعد دردشة King Driver! أنا هنا لمساعدتك في:\n\n- معلومات عن خطط الاشتراك والميزات\n- طرق الدفع والأسعار\n- كيفية استخدام التطبيق\n- **إنشاء الرحلات** - يمكنني مساعدتك في إنشاء الرحلات بطريقتين:\n  1. تحميل ملف (PDF أو صورة أو Excel أو Word) يحتوي على معلومات الرحلة\n  2. وصف تفاصيل الرحلة بالنص\n\nبماذا يمكنني مساعدتك اليوم؟",

            'ur' => "King Driver چیٹ اسسٹنٹ میں خوش آمدید! میں آپ کو مدد کرنے کے لیے یہاں ہوں:\n\n- رکنیت کے منصوبوں اور خصوصیات کی معلومات\n- ادائیگی کے طریقے اور قیمتیں\n- ایپلیکیشن کو کیسے استعمال کریں\n- **سفریں بنانا** - میں آپ کو دو طریقوں سے سفریں بنانے میں مدد کر سکتا ہوں:\n  1. سفر کی معلومات والی فائل (PDF، تصویر، Excel، Word) اپ لوڈ کریں\n  2. سفر کی تفصیلات متن میں بیان کریں\n\nآج میں آپ کی کیا مدد کر سکتا ہوں؟",

            'fa' => "خوش آمدید به دستیار چت King Driver! من اینجا هستم تا در موارد زیر کمکتان باشم:\n\n- اطلاعات درباره پلان‌های اشتراک و ویژگی‌ها\n- روش‌های پرداخت و قیمت‌ها\n- نحوه استفاده از برنامه\n- **ایجاد سفر** - می‌توانم در ایجاد سفر به دو روش کمکتان باشم:\n  1. آپلود فایل (PDF، تصویر، Excel، Word) با اطلاعات سفر\n  2. شرح جزئیات سفر به صورت متن\n\nامروز چطور می‌توانم کمکتان باشم؟",

            'hi' => "King Driver चैट सहायक में आपका स्वागत है! मैं आपकी मदद कर सकता हूं:\n\n- सदस्यता योजनाओं और सुविधाओं की जानकारी\n- भुगतान विधियां और मूल्य\n- एप्लिकेशन का उपयोग कैसे करें\n- **यात्राएं बनाना** - मैं आपको दो तरीकों से यात्राएं बनाने में मदद कर सकता हूं:\n  1. यात्रा की जानकारी वाली फाइल (PDF, छवि, Excel, Word) अपलोड करें\n  2. यात्रा विवरण पाठ में वर्णित करें\n\nआज मैं आपकी क्या मदद कर सकता हूं?",
        ];

        return $messages[$languageCode] ?? $messages['en'];
    }

    public function processFileForTrip(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_chat_session_id' => 'required|exists:user_chat_sessions,id',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,gif,xlsx,xls,docx,doc|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $sessionId = $request->input('user_chat_session_id');

        $session = UserChatSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $documentValidation = $this->documentUsageService->validateDocumentCreation($user);
        if (!$documentValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $documentValidation['message']
            ], 422);
        }

        try {
            $file = $request->file('file');

            Log::info('Processing trip file from chatbot', [
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'user_id' => Auth::id(),
                'session_id' => $sessionId
            ]);

            $result = $this->tripFileProcessorService->processUploadedFile($file);

            if (!$result['success']) {
                $userMessage = UserChatMessage::create([
                    'user_chat_session_id' => $session->id,
                    'user_id' => $user->id,
                    'message_text' => 'File: ' . $file->getClientOriginalName(),
                    'message_type' => 'user',
                    'language_code' => 'en'
                ]);

                $botMessage = UserChatMessage::create([
                    'user_chat_session_id' => $session->id,
                    'user_id' => $user->id,
                    'message_text' => 'Error processing file: ' . $result['message'],
                    'message_type' => 'bot',
                    'language_code' => 'en'
                ]);

                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                    'user_message' => $userMessage,
                    'bot_message' => $botMessage
                ], 422);
            }

            $extractedData = $result['data'];

            if (isset($extractedData['error'])) {
                $userMessage = UserChatMessage::create([
                    'user_chat_session_id' => $session->id,
                    'user_id' => $user->id,
                    'message_text' => 'File: ' . $file->getClientOriginalName(),
                    'message_type' => 'user',
                    'language_code' => 'en'
                ]);

                $botMessage = UserChatMessage::create([
                    'user_chat_session_id' => $session->id,
                    'user_id' => $user->id,
                    'message_text' => 'The uploaded file does not contain valid trip information. Please upload a document with trip details or provide trip information in text format.',
                    'message_type' => 'bot',
                    'language_code' => 'en'
                ]);

                $this->tripFileProcessorService->cleanupTempFile($result['file_path']);

                return response()->json([
                    'success' => false,
                    'message' => 'No trip information found in file',
                    'user_message' => $userMessage,
                    'bot_message' => $botMessage
                ], 422);
            }

            $userMessage = UserChatMessage::create([
                'user_chat_session_id' => $session->id,
                'user_id' => $user->id,
                'message_text' => 'File: ' . $file->getClientOriginalName(),
                'message_type' => 'user',
                'language_code' => 'en'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File processed successfully',
                'extracted_data' => $extractedData,
                'file_path' => $result['file_path'],
                'user_message' => $userMessage
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing trip file from chatbot', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the file',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createTripFromChatbot(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_chat_session_id' => 'required|exists:user_chat_sessions,id',
            'trip_data' => 'required|array',
            'trip_data.vehicle_id' => 'required|exists:vehicles,id',
            'trip_data.driver_id' => 'required|exists:drivers,id',
            'trip_data.received_date' => 'required|date',
            'trip_data.expected_delivery_date' => 'required|date|after:trip_data.received_date',
            'trip_data.waybills' => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $sessionId = $request->input('user_chat_session_id');

        $session = UserChatSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $documentValidation = $this->documentUsageService->validateDocumentCreation($user);
        if (!$documentValidation['valid']) {
            $botMessage = UserChatMessage::create([
                'user_chat_session_id' => $session->id,
                'user_id' => $user->id,
                'message_text' => 'Trip creation failed: ' . $documentValidation['message'],
                'message_type' => 'bot',
                'language_code' => 'en'
            ]);

            return response()->json([
                'success' => false,
                'message' => $documentValidation['message'],
                'bot_message' => $botMessage
            ], 422);
        }

        DB::beginTransaction();
        try {
            $tripData = $request->input('trip_data');

            $trip = Trip::create([
                'vehicle_id' => $tripData['vehicle_id'],
                'driver_id' => $tripData['driver_id'],
                'extra_driver_id' => $tripData['extra_driver_id'] ?? null,
                'received_date' => $tripData['received_date'],
                'expected_delivery_date' => $tripData['expected_delivery_date'],
                'notes' => $tripData['notes'] ?? null,
                'user_id' => Auth::id(),
            ]);

            Log::info('Trip created from chatbot', [
                'trip_id' => $trip->id,
                'user_id' => Auth::id()
            ]);

            foreach ($tripData['waybills'] as $waybillData) {
                $waybill = $trip->waybills()->create([
                    'sender_name' => $waybillData['sender_name'] ?? null,
                    'sender_phone' => $waybillData['sender_phone'] ?? '+966537122999',
                    'sender_country_code' => $waybillData['sender_country_code'] ?? 'SA',
                    'sender_city_id' => $waybillData['sender_city_id'],
                    'sender_address' => $waybillData['sender_address'] ?? null,
                    'recipient_name' => $waybillData['recipient_name'] ?? null,
                    'recipient_phone' => $waybillData['recipient_phone'] ?? '+966537122999',
                    'recipient_country_code' => $waybillData['recipient_country_code'] ?? 'SA',
                    'recipient_city_id' => $waybillData['recipient_city_id'],
                    'recipient_address' => $waybillData['recipient_address'] ?? null,
                    'deliver_to_client' => true,
                    'fare' => 500,
                    'tradable' => false,
                    'payment_method_id' => 1,
                    'paid_by_sender' => false,
                    'receiving_country_code' => $waybillData['receiving_country_code'] ?? 'SA',
                    'receiving_city_id' => $waybillData['receiving_city_id'] ?? $waybillData['sender_city_id'],
                    'receiving_address' => $waybillData['receiving_address'] ?? $waybillData['sender_address'],
                    'delivery_country_code' => $waybillData['delivery_country_code'] ?? 'SA',
                    'delivery_city_id' => $waybillData['delivery_city_id'] ?? $waybillData['recipient_city_id'],
                    'delivery_address' => $waybillData['delivery_address'] ?? $waybillData['recipient_address'],
                    'status' => 'active',
                ]);

                if (isset($waybillData['quantity'])) {
                    $waybill->items()->create([
                        'unit_id' => $waybillData['unit_id'] ?? 1,
                        'valid' => $waybillData['valid'] ?? true,
                        'quantity' => $waybillData['quantity'],
                        'price' => $waybillData['price'] ?? 1500,
                        'good_type_id' => $waybillData['good_type_id'] ?? 1,
                        'weight' => $waybillData['weight'] ?? 0,
                        'dimensions' => $waybillData['dimensions'] ?? '20x60',
                        'dangerous_code' => $waybillData['dangerous_code'] ?? null,
                        'item_number' => '',
                    ]);
                }
            }

            $this->documentUsageService->consumeDocument($user);

            DB::commit();

            Log::info('Trip creation from chatbot completed', ['trip_id' => $trip->id]);

            $tripSummary = "Trip created successfully!\n";
            $tripSummary .= "Trip ID: " . $trip->id . "\n";
            $tripSummary .= "Waybills: " . count($trip->waybills) . "\n";
            $tripSummary .= "From: " . now()->parse($trip->received_date)->format('M d, Y') . "\n";
            $tripSummary .= "To: " . now()->parse($trip->expected_delivery_date)->format('M d, Y');

            $botMessage = UserChatMessage::create([
                'user_chat_session_id' => $session->id,
                'user_id' => $user->id,
                'message_text' => $tripSummary,
                'message_type' => 'bot',
                'language_code' => 'en',
                'metadata' => [
                    'trip_id' => $trip->id,
                    'trip_created' => true
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Trip created successfully',
                'trip' => $trip,
                'bot_message' => $botMessage
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Failed to create trip from chatbot', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            $botMessage = UserChatMessage::create([
                'user_chat_session_id' => $session->id,
                'user_id' => $user->id,
                'message_text' => 'Failed to create trip: ' . $e->getMessage(),
                'message_type' => 'bot',
                'language_code' => 'en'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create trip',
                'error' => $e->getMessage(),
                'bot_message' => $botMessage
            ], 500);
        }
    }
}
