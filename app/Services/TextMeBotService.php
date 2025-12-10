<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class TextMeBotService
{
    protected $apiUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->apiUrl = config('services.textmebot.url');
        $this->apiKey = config('services.textmebot.key');
    }

    public function sendMessage($recipient, $message)
    {
        try {
            $response = Http::get($this->apiUrl, [
                'recipient' => $recipient,
                'apikey' => $this->apiKey,
                'text' => $message,
            ]);

            return $response->json();
        } catch (Exception $e) {
            Log::error('TextMeBot send message failed', [
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function sendDocument($recipient, $pdfContent, $fileName = 'document.pdf')
    {
        try {
            if (!$this->apiUrl || !$this->apiKey) {
                throw new Exception('TextMeBot API credentials not configured.');
            }

            $tempFilePath = storage_path("temp/{$fileName}");

            if (!is_dir(storage_path('temp'))) {
                mkdir(storage_path('temp'), 0755, true);
            }

            file_put_contents($tempFilePath, $pdfContent);

            if (!file_exists($tempFilePath)) {
                throw new Exception('Failed to save temporary PDF file.');
            }

            $response = Http::attach(
                'file',
                fopen($tempFilePath, 'r'),
                $fileName
            )->post($this->apiUrl, [
                'recipient' => $this->formatPhoneNumber($recipient),
                'apikey' => $this->apiKey,
                'type' => 'document',
            ]);

            @unlink($tempFilePath);

            if ($response->failed()) {
                throw new Exception('Failed to send document via WhatsApp: ' . $response->body());
            }

            Log::info('Document sent via WhatsApp successfully', [
                'recipient' => $recipient,
                'file_name' => $fileName,
            ]);

            return $response->json();
        } catch (Exception $e) {
            if (isset($tempFilePath) && file_exists($tempFilePath)) {
                @unlink($tempFilePath);
            }

            Log::error('TextMeBot send document failed', [
                'recipient' => $recipient,
                'file_name' => $fileName,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function sendDocumentWithMessage($recipient, $documentUrl, $message, $fileName = 'document.pdf')
    {
        try {
            if (!$this->apiUrl || !$this->apiKey) {
                throw new Exception('TextMeBot API credentials not configured. Please set TEXTMEBOT_URL and TEXTMEBOT_KEY in environment variables.');
            }

            $formattedRecipient = $this->formatPhoneNumber($recipient);

            Log::info('Sending document to WhatsApp via URL', [
                'recipient' => $formattedRecipient,
                'document_url' => $documentUrl,
                'file_name' => $fileName,
            ]);

            $response = Http::get($this->apiUrl, [
                'recipient' => $formattedRecipient,
		//'recipient' => "+213671486396",
                'apikey' => $this->apiKey,
                'document' => $documentUrl,
                'filename' => $fileName,
                'test' => $message,
                'json' => 'yes',
            ]);

            if ($response->failed()) {
                Log::error('TextMeBot API returned error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'recipient' => $formattedRecipient,
                ]);
                throw new Exception('Failed to send document via WhatsApp: ' . $response->body());
            }

            Log::info('Document sent via WhatsApp successfully', [
                'recipient' => $formattedRecipient,
                'file_name' => $fileName,
                'document_url' => $documentUrl,
            ]);

            return $response->json();
        } catch (Exception $e) {
            Log::error('TextMeBot send document with message failed', [
                'recipient' => $this->formatPhoneNumber($recipient),
                'file_name' => $fileName ?? 'unknown',
                'document_url' => $documentUrl ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    protected function formatPhoneNumber($phoneNumber)
    {
        $phoneNumber = preg_replace('/[^0-9+]/', '', $phoneNumber);

        if (strpos($phoneNumber, '+') !== 0) {
            $phoneNumber = '+' . ltrim($phoneNumber, '0');
        }

        return $phoneNumber;
    }
}
