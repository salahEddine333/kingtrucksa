<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class MultiAIChatService
{
    private string $baseUrl = 'https://ai.server.3ilme.com';
    private int $timeout = 60;

    public const WEBSITE_DEEPSEEK = 'deepseek';
    public const WEBSITE_GEMINI = 'gemini';
    public const WEBSITE_QWEN = 'qwen';

    public const SUPPORTED_WEBSITES = [
        self::WEBSITE_DEEPSEEK,
        self::WEBSITE_GEMINI,
        self::WEBSITE_QWEN,
    ];

    public function websiteStatus(?string $website = null): array
    {
        try {
            $url = $this->baseUrl . '/api/external/website-status';
            if ($website) {
                $url .= '?website=' . urlencode($website);
            }

            $response = $this->makeRequest($url, 'GET');

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error checking website status', [
                'error' => $e->getMessage(),
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to check website status',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function selectWebsite(string $website): array
    {
        try {
            if (!in_array($website, self::SUPPORTED_WEBSITES)) {
                return [
                    'success' => false,
                    'message' => 'Unsupported website. Must be: ' . implode(', ', self::SUPPORTED_WEBSITES),
                ];
            }

            $response = $this->makeRequest(
                $this->baseUrl . '/api/external/website-select',
                'POST',
                ['website' => $website]
            );

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error selecting website', [
                'error' => $e->getMessage(),
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to select website',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getChatList(string $website): array
    {
        try {
            if (!in_array($website, self::SUPPORTED_WEBSITES)) {
                return [
                    'success' => false,
                    'message' => 'Unsupported website',
                ];
            }

            $response = $this->makeRequest(
                $this->baseUrl . '/api/external/chat-list?website=' . urlencode($website),
                'GET'
            );

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error getting chat list', [
                'error' => $e->getMessage(),
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to get chat list',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function createChat(string $website): array
    {
        try {
            if (!in_array($website, self::SUPPORTED_WEBSITES)) {
                return [
                    'success' => false,
                    'message' => 'Unsupported website',
                ];
            }

            $response = $this->makeRequest(
                $this->baseUrl . '/api/external/chat-create',
                'POST',
                ['website' => $website]
            );

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error creating chat', [
                'error' => $e->getMessage(),
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to create chat',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function navigateToChat(int $chatId, string $website): array
    {
        try {
            if (!in_array($website, self::SUPPORTED_WEBSITES)) {
                return [
                    'success' => false,
                    'message' => 'Unsupported website',
                ];
            }

            $response = $this->makeRequest(
                $this->baseUrl . '/api/external/chat-navigate',
                'POST',
                [
                    'chat_id' => $chatId,
                    'website' => $website,
                ]
            );

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error navigating to chat', [
                'error' => $e->getMessage(),
                'chat_id' => $chatId,
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to navigate to chat',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function sendMessage(int $chatId, string $message, string $website, ?array $files = null): array
    {
        try {
            if (!in_array($website, self::SUPPORTED_WEBSITES)) {
                return [
                    'success' => false,
                    'message' => 'Unsupported website',
                ];
            }

            if (empty(trim($message))) {
                return [
                    'success' => false,
                    'message' => 'Message cannot be empty',
                ];
            }

            if ($files && !empty($files)) {
                return $this->sendMessageWithFiles($chatId, $message, $website, $files);
            }

            $response = $this->makeRequest(
                $this->baseUrl . '/api/external/chat',
                'POST',
                [
                    'chat_id' => $chatId,
                    'message' => $message,
                    'website' => $website,
                ]
            );

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error sending message', [
                'error' => $e->getMessage(),
                'chat_id' => $chatId,
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage(),
            ];
        }
    }

    private function sendMessageWithFiles(int $chatId, string $message, string $website, array $files): array
    {
        try {
            $ch = curl_init();

            $postFields = [
                'chat_id' => $chatId,
                'message' => $message,
                'website' => $website,
            ];

            foreach ($files as $index => $filePath) {
                $postFields["files[$index]"] = new \CURLFile($filePath);
            }

            curl_setopt_array($ch, [
                CURLOPT_URL => $this->baseUrl . '/api/external/chat',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => $this->timeout,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postFields,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            $curlErrno = curl_errno($ch);

            curl_close($ch);

            if ($curlErrno !== 0) {
                Log::error('cURL error sending message with files', [
                    'error' => $curlError,
                    'errno' => $curlErrno,
                ]);

                return [
                    'success' => false,
                    'message' => 'Failed to send message with files',
                    'error' => $curlError,
                ];
            }

            if ($httpCode >= 400) {
                Log::error('API error sending message with files', [
                    'status' => $httpCode,
                    'response' => $response,
                ]);

                return [
                    'success' => false,
                    'message' => 'Failed to send message with files',
                    'error' => $response,
                ];
            }

            $data = json_decode($response, true);

            if ($data && isset($data['success']) && $data['success']) {
                return [
                    'success' => true,
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to send message with files',
                'data' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Exception sending message with files', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send message with files',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function generateImage(string $description, string $website, ?int $chatId = null): array
    {
        try {
            if (!in_array($website, [self::WEBSITE_GEMINI, self::WEBSITE_QWEN])) {
                return [
                    'success' => false,
                    'message' => 'Image generation only available for Gemini or Qwen',
                ];
            }

            if (empty(trim($description))) {
                return [
                    'success' => false,
                    'message' => 'Image description cannot be empty',
                ];
            }

            $payload = [
                'description' => $description,
                'website' => $website,
            ];

            if ($chatId) {
                $payload['chat_id'] = $chatId;
            }

            $response = $this->makeRequest(
                $this->baseUrl . '/api/external/generate-image',
                'POST',
                $payload
            );

            if (!$response['success']) {
                return $response;
            }

            return [
                'success' => true,
                'data' => $response['data'],
            ];
        } catch (\Exception $e) {
            Log::error('Error generating image', [
                'error' => $e->getMessage(),
                'website' => $website,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to generate image',
                'error' => $e->getMessage(),
            ];
        }
    }

    private function makeRequest(string $url, string $method = 'GET', ?array $data = null): array
    {
        try {
            $ch = curl_init();

            $headers = [
                'Content-Type: application/json',
                'Accept: application/json',
            ];

            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => $this->timeout,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ];

            if ($method === 'POST') {
                $options[CURLOPT_POST] = true;
                if ($data) {
                    $options[CURLOPT_POSTFIELDS] = json_encode($data);
                }
            } elseif ($method === 'PUT') {
                $options[CURLOPT_CUSTOMREQUEST] = 'PUT';
                if ($data) {
                    $options[CURLOPT_POSTFIELDS] = json_encode($data);
                }
            } elseif ($method === 'DELETE') {
                $options[CURLOPT_CUSTOMREQUEST] = 'DELETE';
            }

            curl_setopt_array($ch, $options);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            $curlErrno = curl_errno($ch);

            curl_close($ch);

            if ($curlErrno !== 0) {
                Log::error('cURL Connection Error', [
                    'error' => $curlError,
                    'errno' => $curlErrno,
                    'url' => $url,
                ]);

                return [
                    'success' => false,
                    'message' => 'Connection failed to AI service',
                    'error' => $curlError,
                ];
            }

            if ($httpCode >= 400) {
                Log::error('API Request Error', [
                    'status' => $httpCode,
                    'url' => $url,
                    'response' => $response,
                ]);

                $errorMessage = match($httpCode) {
                    401 => 'Authentication failed',
                    429 => 'Rate limit exceeded. Please try again later.',
                    500, 502, 503 => 'AI service is temporarily unavailable',
                    default => 'Request failed with status ' . $httpCode,
                };

                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'status_code' => $httpCode,
                ];
            }

            $decodedResponse = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON decode error', [
                    'error' => json_last_error_msg(),
                    'response' => $response,
                ]);

                return [
                    'success' => false,
                    'message' => 'Invalid response from AI service',
                ];
            }

            return [
                'success' => true,
                'data' => $decodedResponse,
            ];
        } catch (\Exception $e) {
            Log::error('Exception in makeRequest', [
                'error' => $e->getMessage(),
                'url' => $url,
            ]);

            return [
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error' => $e->getMessage(),
            ];
        }
    }
}
