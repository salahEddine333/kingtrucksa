<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TripFileProcessorService
{
    private MultiAIChatService $multiAIChatService;
    private const SUPPORTED_FORMATS = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'xlsx', 'xls', 'docx', 'doc'];
    private const MAX_FILE_SIZE = 10 * 1024 * 1024;

    public function __construct(MultiAIChatService $multiAIChatService)
    {
        $this->multiAIChatService = $multiAIChatService;
    }

    public function processUploadedFile($file)
    {
        try {
            $validation = $this->validateFile($file);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message'],
                ];
            }

            $filePath = $this->storeFile($file);
            if (!$filePath) {
                return [
                    'success' => false,
                    'message' => 'Failed to store uploaded file',
                ];
            }

            $extractedData = $this->extractTripData($filePath);

            if (!$extractedData['success']) {
                Storage::delete($filePath);
                return $extractedData;
            }

            return [
                'success' => true,
                'data' => $extractedData['data'],
                'file_path' => $filePath,
                'original_filename' => $file->getClientOriginalName(),
            ];

        } catch (\Exception $e) {
            Log::error('Error processing trip file', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'An error occurred while processing the file',
                'error' => $e->getMessage(),
            ];
        }
    }

    private function validateFile($file): array
    {
        if (!$file || !$file->isValid()) {
            return [
                'valid' => false,
                'message' => 'Invalid file uploaded',
            ];
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::SUPPORTED_FORMATS)) {
            return [
                'valid' => false,
                'message' => 'Unsupported file format. Supported formats: ' . implode(', ', self::SUPPORTED_FORMATS),
            ];
        }

        if ($file->getSize() > self::MAX_FILE_SIZE) {
            return [
                'valid' => false,
                'message' => 'File size exceeds maximum allowed size of 10MB',
            ];
        }

        return [
            'valid' => true,
        ];
    }

    private function storeFile($file): ?string
    {
        try {
            $path = $file->store('trip-files/' . now()->format('Y/m/d'), 'local');
            return $path;
        } catch (\Exception $e) {
            Log::error('Failed to store file', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    private function extractTripData(string $filePath): array
    {
        try {
            $fullPath = storage_path('app/' . $filePath);

            if (!file_exists($fullPath)) {
                return [
                    'success' => false,
                    'message' => 'Stored file not found',
                ];
            }

            $chatSession = $this->createExtractionSession();
            if (!$chatSession['success']) {
                return $chatSession;
            }

            $extractionPrompt = $this->buildExtractionPrompt();

            $result = $this->multiAIChatService->sendMessage(
                $chatSession['data']['external_chat_id'],
                $extractionPrompt,
                'deepseek',
                [$fullPath]
            );

            if (!$result['success']) {
                return [
                    'success' => false,
                    'message' => 'Failed to process file with AI service',
                    'error' => $result['message'] ?? 'Unknown error',
                ];
            }

            $extractedData = $this->parseAIResponse($result['data']['response'] ?? $result['message'] ?? '');

            return [
                'success' => true,
                'data' => $extractedData,
            ];

        } catch (\Exception $e) {
            Log::error('Error extracting trip data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Error extracting trip data from file',
                'error' => $e->getMessage(),
            ];
        }
    }

    private function createExtractionSession(): array
    {
        try {
            $result = $this->multiAIChatService->createChat('deepseek');

            if (!$result['success']) {
                return [
                    'success' => false,
                    'message' => 'Failed to create extraction session',
                ];
            }

            $chatData = $result['data']['chat'] ?? [];

            return [
                'success' => true,
                'data' => [
                    'external_chat_id' => $chatData['id'] ?? null,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Error creating extraction session', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to create extraction session',
            ];
        }
    }

    private function buildExtractionPrompt(): string
    {
        return <<<'PROMPT'
Please analyze the uploaded document and extract the following trip information. Return the data in JSON format ONLY (no additional text).

Expected fields to extract:
{
  "received_date": "YYYY-MM-DD format",
  "expected_delivery_date": "YYYY-MM-DD format",
  "vehicle_plate": "vehicle plate number",
  "driver_name": "driver name",
  "driver_phone": "+966XXXXXXXXX format",
  "waybills": [
    {
      "sender_name": "sender name",
      "sender_city": "city name",
      "recipient_name": "recipient name",
      "recipient_city": "city name",
      "quantity": "numeric value",
      "good_type": "type of goods",
      "weight": "numeric value in kg",
      "dimensions": "dimensions as string (e.g., 20x60)",
      "notes": "any additional notes"
    }
  ],
  "notes": "general trip notes"
}

Rules:
- Extract only information that is clearly visible in the document
- Use null for fields that cannot be determined
- Ensure dates are in YYYY-MM-DD format
- For phone numbers, ensure they include country code
- Return valid JSON that can be parsed
- If the document doesn't contain trip information, return {"error": "Document does not contain trip information"}
PROMPT;
    }

    private function parseAIResponse(string $response): array
    {
        try {
            $jsonMatch = preg_match('/\{[\s\S]*\}/', $response, $matches);

            if (!$jsonMatch || empty($matches)) {
                Log::warning('No JSON found in AI response', [
                    'response' => substr($response, 0, 200),
                ]);

                return [
                    'error' => 'Unable to parse extracted data',
                ];
            }

            $extractedJson = json_decode($matches[0], true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::warning('JSON decode error in parseAIResponse', [
                    'error' => json_last_error_msg(),
                    'json_string' => substr($matches[0], 0, 500),
                ]);

                return [
                    'error' => 'Invalid extracted data format',
                ];
            }

            if (isset($extractedJson['error'])) {
                return $extractedJson;
            }

            return $this->normalizeExtractedData($extractedJson);

        } catch (\Exception $e) {
            Log::error('Error parsing AI response', [
                'error' => $e->getMessage(),
                'response_sample' => substr($response, 0, 300),
            ]);

            return [
                'error' => 'Error parsing extracted data: ' . $e->getMessage(),
            ];
        }
    }

    private function normalizeExtractedData(array $data): array
    {
        return [
            'received_date' => $data['received_date'] ?? null,
            'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
            'vehicle_plate' => $data['vehicle_plate'] ?? null,
            'driver_name' => $data['driver_name'] ?? null,
            'driver_phone' => $data['driver_phone'] ?? null,
            'waybills' => $this->normalizeWaybills($data['waybills'] ?? []),
            'notes' => $data['notes'] ?? null,
            'raw_response' => $data,
        ];
    }

    private function normalizeWaybills(array $waybills): array
    {
        return array_map(fn($waybill) => [
            'sender_name' => $waybill['sender_name'] ?? null,
            'sender_city' => $waybill['sender_city'] ?? null,
            'recipient_name' => $waybill['recipient_name'] ?? null,
            'recipient_city' => $waybill['recipient_city'] ?? null,
            'quantity' => $waybill['quantity'] ?? null,
            'good_type' => $waybill['good_type'] ?? null,
            'weight' => $waybill['weight'] ?? null,
            'dimensions' => $waybill['dimensions'] ?? null,
            'notes' => $waybill['notes'] ?? null,
        ], $waybills);
    }

    public function cleanupTempFile(string $filePath): bool
    {
        try {
            if (Storage::exists($filePath)) {
                Storage::delete($filePath);
                return true;
            }
            return true;
        } catch (\Exception $e) {
            Log::warning('Failed to cleanup temp file', [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
