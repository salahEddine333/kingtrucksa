<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MultiAIChatSession;
use App\Models\MultiAIGeneratedImage;
use App\Services\MultiAIChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MultiAIChatController extends Controller
{
    protected MultiAIChatService $multiAIService;

    public function __construct(MultiAIChatService $multiAIService)
    {
        $this->middleware('auth');
        $this->multiAIService = $multiAIService;
    }

    public function checkWebsiteStatus(Request $request)
    {
        try {
            $website = $request->query('website');

            $result = $this->multiAIService->websiteStatus($website);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check website status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function selectWebsite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'website' => 'required|string|in:deepseek,gemini,qwen',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $website = $request->input('website');
            $result = $this->multiAIService->selectWebsite($website);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to select website',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getChatList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'website' => 'required|string|in:deepseek,gemini,qwen',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $website = $request->input('website');
            $result = $this->multiAIService->getChatList($website);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'chats' => $result['data']['chats'] ?? [],
                    'website' => $website,
                ]);
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get chat list',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function createChat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'website' => 'required|string|in:deepseek,gemini,qwen',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = Auth::user();
            $website = $request->input('website');

            $result = $this->multiAIService->createChat($website);

            if ($result['success']) {
                $chatData = $result['data']['chat'] ?? [];

                $session = MultiAIChatSession::create([
                    'user_id' => $user->id,
                    'ai_website' => $website,
                    'external_chat_id' => $chatData['id'] ?? null,
                    'external_chat_url' => $chatData['chat_url'] ?? null,
                    'title' => $chatData['title'] ?? 'New Chat',
                    'is_active' => true,
                ]);

                return response()->json([
                    'success' => true,
                    'session' => $session,
                    'chat' => $chatData,
                ]);
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create chat',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|exists:multi_ai_chat_sessions,id',
            'message' => 'required|string|min:1|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = Auth::user();
            $sessionId = $request->input('session_id');
            $message = $request->input('message');

            $session = MultiAIChatSession::where('id', $sessionId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $files = null;
            if ($request->hasFile('files')) {
                $files = [];
                foreach ($request->file('files') as $file) {
                    $files[] = $file->getRealPath();
                }
            }

            $result = $this->multiAIService->sendMessage(
                $session->external_chat_id,
                $message,
                $session->ai_website,
                $files
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'response' => $result['data']['response'] ?? null,
                    'message' => $message,
                    'website' => $session->ai_website,
                ]);
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function generateImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prompt' => 'required|string|min:5|max:1000',
            'website' => 'required|string|in:gemini,qwen',
            'session_id' => 'nullable|exists:multi_ai_chat_sessions,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = Auth::user();
            $prompt = $request->input('prompt');
            $website = $request->input('website');
            $sessionId = $request->input('session_id');

            $session = null;
            if ($sessionId) {
                $session = MultiAIChatSession::where('id', $sessionId)
                    ->where('user_id', $user->id)
                    ->first();
            }

            $result = $this->multiAIService->generateImage(
                $prompt,
                $website,
                $session?->external_chat_id
            );

            if ($result['success']) {
                $imageData = $result['data'];

                $image = MultiAIGeneratedImage::create([
                    'user_id' => $user->id,
                    'multi_ai_chat_session_id' => $sessionId,
                    'ai_website' => $website,
                    'prompt' => $prompt,
                    'filename' => $imageData['image_filename'] ?? null,
                    'file_path' => $imageData['image_path'] ?? null,
                    'response_text' => $imageData['response'] ?? null,
                    'image_id_from_api' => $imageData['image_id'] ?? null,
                    'metadata' => [
                        'api_response' => $imageData,
                    ],
                ]);

                return response()->json([
                    'success' => true,
                    'image' => $image,
                    'response' => $imageData['response'] ?? null,
                ]);
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate image',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getSessions(Request $request)
    {
        try {
            $user = Auth::user();
            $website = $request->query('website');

            $query = MultiAIChatSession::where('user_id', $user->id)
                ->where('is_active', true)
                ->orderBy('created_at', 'desc');

            if ($website) {
                $query->where('ai_website', $website);
            }

            $sessions = $query->get();

            return response()->json([
                'success' => true,
                'sessions' => $sessions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get sessions',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getSession($sessionId)
    {
        try {
            $user = Auth::user();

            $session = MultiAIChatSession::where('id', $sessionId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'session' => $session,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Session not found',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    public function deleteSession($sessionId)
    {
        try {
            $user = Auth::user();

            $session = MultiAIChatSession::where('id', $sessionId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $session->delete();

            return response()->json([
                'success' => true,
                'message' => 'Session deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete session',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getGeneratedImages(Request $request)
    {
        try {
            $user = Auth::user();
            $website = $request->query('website');

            $query = MultiAIGeneratedImage::where('user_id', $user->id)
                ->orderBy('created_at', 'desc');

            if ($website) {
                $query->where('ai_website', $website);
            }

            $images = $query->get();

            return response()->json([
                'success' => true,
                'images' => $images,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get images',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteImage($imageId)
    {
        try {
            $user = Auth::user();

            $image = MultiAIGeneratedImage::where('id', $imageId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
