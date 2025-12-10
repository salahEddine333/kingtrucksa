<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Services\SpeechToTextService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    protected $speechService;

    public function __construct(SpeechToTextService $speechService)
    {
        $this->middleware('auth:admin');
        $this->speechService = $speechService;
    }

    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $chatSessions = ChatSession::where('admin_id', $admin->id)
            ->with('latestMessage')
            ->orderBy('created_at', 'desc')
            ->get();

        $currentSession = $chatSessions->first();
        $messages = [];

        if ($currentSession) {
            $messages = $currentSession->messages()->get();
        }

        $languages = $this->speechService->getSupportedLanguages();

        return view('admin.chat.index', compact('chatSessions', 'currentSession', 'messages', 'languages'));
    }

    public function createSession(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $session = ChatSession::create([
            'admin_id' => $admin->id,
            'title' => $request->input('title', 'Chat Session - ' . now()->format('M d, Y H:i'))
        ]);

        return response()->json([
            'success' => true,
            'session' => $session
        ]);
    }

    public function getSession($sessionId)
    {
        $admin = Auth::guard('admin')->user();
        $session = ChatSession::where('admin_id', $admin->id)
            ->findOrFail($sessionId);

        $messages = $session->messages()->get();

        return view('admin.chat.index', [
            'chatSessions' => ChatSession::where('admin_id', $admin->id)->orderBy('created_at', 'desc')->get(),
            'currentSession' => $session,
            'messages' => $messages,
            'languages' => $this->speechService->getSupportedLanguages()
        ]);
    }

    public function storeMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chat_session_id' => 'required|exists:chat_sessions,id',
            'message_text' => 'required|string|min:1',
            'language_code' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $admin = Auth::guard('admin')->user();
        $session = ChatSession::where('admin_id', $admin->id)
            ->findOrFail($request->input('chat_session_id'));

        $message = ChatMessage::create([
            'chat_session_id' => $session->id,
            'admin_id' => $admin->id,
            'message_text' => $request->input('message_text'),
            'language_code' => $request->input('language_code', 'en-US'),
            'is_voice_transcribed' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function transcribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'audio' => 'required|file|mimes:wav,mp3,ogg,flac,m4a,webm|max:10240',
            'language' => 'nullable|string',
            'chat_session_id' => 'required|exists:chat_sessions,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $admin = Auth::guard('admin')->user();

        $session = ChatSession::where('admin_id', $admin->id)
            ->findOrFail($request->input('chat_session_id'));

        try {
            $audioFile = $request->file('audio');
            $language = $request->input('language', 'en-US');

            $audioPath = $audioFile->store('chat-audio', 'public');

            \Log::info('Audio file transcription started', [
                'file' => $audioFile->getClientOriginalName(),
                'mime' => $audioFile->getMimeType(),
                'size' => $audioFile->getSize(),
                'language' => $language
            ]);

            $result = $this->speechService->transcribe(
                $audioFile->getRealPath(),
                $language
            );

            if ($result['success'] ?? false) {
                $message = ChatMessage::create([
                    'chat_session_id' => $session->id,
                    'admin_id' => $admin->id,
                    'message_text' => $result['text'],
                    'audio_file_path' => $audioPath,
                    'language_code' => $language,
                    'is_voice_transcribed' => true
                ]);

                \Log::info('Audio transcription successful', [
                    'message_id' => $message->id,
                    'text_length' => strlen($result['text'])
                ]);

                return response()->json([
                    'success' => true,
                    'text' => $result['text'],
                    'message' => $message
                ]);
            } else {
                Storage::disk('public')->delete($audioPath);

                $errorMessage = $result['error'] ?? 'Transcription failed';
                \Log::warning('Audio transcription failed', [
                    'error' => $errorMessage
                ]);

                return response()->json([
                    'success' => false,
                    'error' => $errorMessage
                ], 400);
            }

        } catch (\Exception $e) {
            \Log::error('Transcription exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $errorMessage = $e->getMessage();

            if (strpos($errorMessage, 'FFmpeg') !== false || strpos($errorMessage, 'ffprobe') !== false) {
                $errorMessage = 'Audio processing service is not available. Please contact your administrator to install FFmpeg. ' . $errorMessage;
            }

            return response()->json([
                'success' => false,
                'error' => $errorMessage
            ], 500);
        }
    }

    public function getMessages($sessionId)
    {
        $admin = Auth::guard('admin')->user();
        $session = ChatSession::where('admin_id', $admin->id)
            ->findOrFail($sessionId);

        $messages = $session->messages()->get();

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    public function getLanguages()
    {
        $languages = $this->speechService->getSupportedLanguages();

        return response()->json([
            'success' => true,
            'languages' => $languages
        ]);
    }

    public function deleteSession($sessionId)
    {
        $admin = Auth::guard('admin')->user();
        $session = ChatSession::where('admin_id', $admin->id)
            ->findOrFail($sessionId);

        $session->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chat session deleted successfully'
        ]);
    }

    public function checkAudioDependencies()
    {
        $audioFormatService = new \App\Services\AudioFormatService();
        $status = $audioFormatService->verifyFFmpegDependencies();

        return response()->json([
            'success' => $status['all_available'],
            'status' => $status
        ], $status['all_available'] ? 200 : 503);
    }
}
