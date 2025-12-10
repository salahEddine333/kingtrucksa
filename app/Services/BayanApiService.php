<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ApiIntegration;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class BayanApiService
{
    private $baseUrl;
    private $stagingUrl;
    private $isProduction;
    private const MAX_RETRIES = 3;
    private const RETRY_DELAY = 1000;

    public function __construct()
    {
        $this->baseUrl = 'https://bayan.api.elm.sa/api/v1/freight-forwarder';
        $this->stagingUrl = 'https://bayan-stg.api.elm.sa/api/v1/freight-forwarder';
        $this->isProduction = config('app.env') === 'production';
    }

    private function getHeaders($bodyContent = null)
    {
        $connection = $this->getApiConnection();

        if (!$connection) {
            throw new \Exception('API integration settings not found.');
        }

        $headers = [
            'Cookie' => '359f36246b6c1945f7af5c92f47c7406=f5d152e15680ba338af1b08d206e5a01; BIGipServerscale-openshift-v4=1679779594.20480.0000; NSC_Q-XTM-SW-KC034-8135=ffffffffc3a0a45945525d5f4f58455e445a4a4229f7; TS01628e9b=012d3c345f23cc9401d3ca00f459eb175bcf9d366972b7a240dd610646afb7dbf4ac5fc5a0de98b7f9ea4babbd872529214317c9d09f5552162d29d92d157b423a325b39ecdbeef5440e4d984b606a975758276fab5a5d2c6fd7d83e1f89521383d3decb58',
            'Content-Type' => 'application/json',
            'Host' => 'rabet-bayan.api.elm.sa',
            'Accept' => '*/*',
            'Accept-Encoding' => 'gzip,deflate,br',
            'Connection' => 'keep-alive',
            'app_id' => $connection->app_id,
            'app_key' => $connection->app_key,
            'client_id' => $connection->client_id,
        ];

        // Calculate Content-Length if body content is provided
        if ($bodyContent !== null) {
            $headers['Content-Length'] = strlen(json_encode($bodyContent));
        }

        return $headers;
    }
    /**
     * Get API connection based on current date
     */
    private function getApiConnection()
    {
        $currentDate = Carbon::now()->format('Y-m-d');

        return ApiIntegration::orderBy('id')->first();
    }

    /**
     * Execute HTTP request with retry logic
     */
    private function executeWithRetry(callable $requestFn, string $operation = 'API operation')
    {
        $lastError = null;
        $attempt = 0;

        while ($attempt < self::MAX_RETRIES) {
            try {
                $attempt++;
                Log::info("Attempt $attempt/$" . self::MAX_RETRIES . " for $operation");

                $response = $requestFn();

                if ($response->successful()) {
                    return $response;
                }

                $lastError = $response->body();

                if ($attempt < self::MAX_RETRIES && $this->isRetryableError($response->status())) {
                    $delay = self::RETRY_DELAY * $attempt;
                    Log::warning("Retryable error on attempt $attempt, waiting ${delay}ms");
                    usleep($delay * 1000);
                    continue;
                }

                break;
            } catch (\Exception $e) {
                $lastError = $e->getMessage();

                if ($attempt < self::MAX_RETRIES && $this->isRetryableException($e)) {
                    $delay = self::RETRY_DELAY * $attempt;
                    Log::warning("Retryable exception on attempt $attempt: {$e->getMessage()}, waiting ${delay}ms");
                    usleep($delay * 1000);
                    continue;
                }

                throw $e;
            }
        }

        throw new \Exception("$operation failed after " . self::MAX_RETRIES . " attempts. Last error: $lastError");
    }

    /**
     * Check if HTTP status code is retryable
     */
    private function isRetryableError(int $statusCode): bool
    {
        return in_array($statusCode, [408, 429, 500, 502, 503, 504]);
    }

    /**
     * Check if exception is retryable
     */
    private function isRetryableException(\Exception $e): bool
    {
        $message = strtolower($e->getMessage());

        return strpos($message, 'timeout') !== false ||
            strpos($message, 'connection') !== false ||
            strpos($message, 'dns') !== false ||
            strpos($message, 'network') !== false ||
            strpos($message, 'temporary failure') !== false ||
            strpos($message, 'curl error 6') !== false ||
            strpos($message, 'getaddrinfo') !== false ||
            strpos($message, 'name resolution') !== false ||
            strpos($message, 'could not resolve') !== false ||
            strpos($message, 'host unreachable') !== false;
    }

    /**
     * Get the appropriate API URL
     */
    private function getApiUrl()
    {
        //return $this->isProduction ? $this->baseUrl : $this->stagingUrl; // Using freight-forwarder endpoint
        return 'https://rabet-bayan.api.elm.sa/api/v1/freight-forwarder';
    }

    /**
     * Create a new trip in Bayan system
     */
    public function createTrip($tripData)
    {
        try {
            Log::info('Bayan API - Creating Trip', [
                'url' => $this->getApiUrl() . '/trip',
                'data' => $tripData
            ]);

            $response = $this->executeWithRetry(
                fn() => Http::timeout(60)->withHeaders($this->getHeaders($tripData))
                    ->post($this->getApiUrl() . '/trip', $tripData),
                'Create Trip'
            );

            Log::info('Bayan API - Create Trip Response', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            if ($response->status() === 401) {
                throw new \Exception('Authentication failed. Please check your API credentials.');
            }

            if ($response->status() === 403) {
                throw new \Exception('Access forbidden. Please verify your client permissions and time window.');
            }

            if ($response->status() === 400) {
                $errorBody = $response->json();
                $errorMessage = isset($errorBody['message']) ? $errorBody['message'] : 'Validation error';
                throw new \Exception('Validation error: ' . $errorMessage);
            }

            Log::error('Bayan API Error - Create Trip', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to create trip. Status: ' . $response->status() . ' - ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Create Trip', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    /**
     * Create trip with async method (alternative implementation)
     */
    public function createTripAsync($body)
    {
        // Get connection settings from database
        $connection = $this->getApiConnection();

        if (!$connection) {
            throw new \Exception('API integration settings not found.');
        }

        try {
            // Make the POST request with all required headers
            $response = Http::withHeaders([
                'Cookie' => '359f36246b6c1945f7af5c92f47c7406=f5d152e15680ba338af1b08d206e5a01; BIGipServerscale-openshift-v4=1679779594.20480.0000; NSC_Q-XTM-SW-KC034-8135=ffffffffc3a0a45945525d5f4f58455e445a4a4229f7; TS01628e9b=012d3c345f23cc9401d3ca00f459eb175bcf9d366972b7a240dd610646afb7dbf4ac5fc5a0de98b7f9ea4babbd872529214317c9d09f5552162d29d92d157b423a325b39ecdbeef5440e4d984b606a975758276fab5a5d2c6fd7d83e1f89521383d3decb58',
                'Content-Type' => 'application/json',
                'Host' => 'rabet-bayan.api.elm.sa',
                'Accept' => '*/*',
                'Accept-Encoding' => 'gzip,deflate,br',
                'Connection' => 'keep-alive',
                'app_id' => $connection->app_id,
                'app_key' => $connection->app_key,
                'client_id' => $connection->client_id,
            ])->post($this->getApiUrl() . '/trip', $body);

            // Check for success
            if (!$response->successful()) {
                $error = $response->body();
                throw new Exception("API Error: {$response->status()} - {$error}");
            }

            // Return the response body
            return $response->json();

        } catch (Exception $e) {
            throw new Exception("API Request Failed: " . $e->getMessage());
        }
    }

    /**
     * Update vehicle or driver in existing trip
     */
    public function updateVehicleOrDriver($tripData)
    {
        try {
            // Log the request data for debugging
            Log::info('Bayan API - Updating Vehicle/Driver', [
                'url' => $this->getApiUrl() . '/trip',
                'headers' => $this->getHeaders($tripData),
                'data' => $tripData
            ]);

            $response = Http::timeout(60)->withHeaders($this->getHeaders($tripData))
                ->put($this->getApiUrl() . '/trip', $tripData);

            // Log the response for debugging
            Log::info('Bayan API - Update Vehicle/Driver Response', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            // Handle specific error codes
            if ($response->status() === 401) {
                throw new \Exception('Authentication failed. Please check your API credentials.');
            }

            if ($response->status() === 403) {
                throw new \Exception('Access forbidden. Please verify your client permissions and time window.');
            }

            if ($response->status() === 400) {
                $errorBody = $response->json();
                $errorMessage = isset($errorBody['message']) ? $errorBody['message'] : 'Validation error';
                throw new \Exception('Validation error: ' . $errorMessage);
            }

            Log::error('Bayan API Error - Update Vehicle/Driver', [
                'status' => $response->status(),
                'response' => $response->body(),
                'headers' => $response->headers()
            ]);

            throw new \Exception('Failed to update vehicle/driver. Status: ' . $response->status() . ' - ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Update Vehicle/Driver', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Add waybill to existing trip
     */
    public function addWaybill($waybillData)
    {
        try {
            Log::info('Bayan API - Adding Waybill', [
                'url' => $this->getApiUrl() . '/trip/waybill',
                'data' => $waybillData
            ]);

            $response = Http::timeout(60)->withHeaders($this->getHeaders())
                ->post($this->getApiUrl() . '/trip/waybill', $waybillData);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bayan API Error - Add Waybill', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to add waybill: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Add Waybill', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Update existing waybill
     */
    public function updateWaybill($waybillData)
    {
        try {
            Log::info('Bayan API - Updating Waybill', [
                'url' => $this->getApiUrl() . '/trip/waybill',
                'data' => $waybillData
            ]);

            $response = Http::timeout(60)->withHeaders($this->getHeaders())
                ->put($this->getApiUrl() . '/trip/waybill', $waybillData);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bayan API Error - Update Waybill', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to update waybill: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Update Waybill', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Close waybill
     */
    public function closeWaybill($waybillId, $actualDeliveryDate)
    {
        try {
            $data = [
                'waybillId' => $waybillId,
                'actualDeliveryDate' => $actualDeliveryDate
            ];

            Log::info('Bayan API - Closing Waybill', [
                'url' => $this->getApiUrl() . '/trip/waybill/close',
                'data' => $data
            ]);

            $response = Http::timeout(60)->withHeaders($this->getHeaders())
                ->put($this->getApiUrl() . '/trip/waybill/close', $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bayan API Error - Close Waybill', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to close waybill: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Close Waybill', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Cancel waybill
     */
    public function cancelWaybill($waybillId, $reasonId)
    {
        try {
            $data = [
                'waybillId' => $waybillId,
                'reasonId' => $reasonId
            ];

            Log::info('Bayan API - Canceling Waybill', [
                'url' => $this->getApiUrl() . '/trip/waybill/cancel',
                'data' => $data
            ]);

            $response = Http::timeout(60)->withHeaders($this->getHeaders())
                ->put($this->getApiUrl() . '/trip/waybill/cancel', $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bayan API Error - Cancel Waybill', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to cancel waybill: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Cancel Waybill', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Get trip details
     */
    public function getTripDetails($tripId)
    {
        try {
            Log::info('Bayan API - Getting Trip Details', [
                'url' => $this->getApiUrl() . '/trip/' . $tripId,
                'tripId' => $tripId
            ]);

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(60)
                ->get($this->getApiUrl() . '/trip/' . $tripId);

            if ($response->successful()) {
                return $response->json();
            }

            if ($response->status() === 404) {
                throw new \Exception('Trip not found.');
            }

            Log::error('Bayan API Error - Get Trip Details', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to get trip details: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Get Trip Details', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Get trip PDF
     */
    public function getTripPdf($tripId)
    {
        try {
            Log::info('Bayan API - Getting Trip PDF', [
                'url' => $this->getApiUrl() . '/trip/' . $tripId . '/print',
                'tripId' => $tripId
            ]);

            $response = $this->executeWithRetry(
                fn() => Http::withHeaders($this->getHeaders())
                    ->timeout(60)
                    ->get($this->getApiUrl() . '/trip/' . $tripId . '/print'),
                "Get Trip PDF for ID: $tripId"
            );

            if ($response->status() === 404) {
                throw new \Exception('Trip not found.');
            }

            if (!$response->successful()) {
                Log::error('Bayan API Error - Get Trip PDF', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                throw new \Exception('Failed to get trip PDF: ' . $response->body());
            }

            Log::info('Trip PDF retrieved successfully', [
                'tripId' => $tripId,
                'size' => strlen($response->body())
            ]);

            return $response->body();

        } catch (\Exception $e) {
            Log::error('Bayan API Exception - Get Trip PDF', [
                'tripId' => $tripId,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Test API connection
     */
    public function testConnection()
    {
        try {
            $connection = $this->getApiConnection();

            if (!$connection) {
                return [
                    'success' => false,
                    'message' => 'No API integration settings found for current time window.'
                ];
            }

            // Test with a simple request (you might need to adjust this endpoint)
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(10)
                ->get($this->getApiUrl() . '/test'); // Adjust endpoint as needed

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'message' => $response->successful() ? 'Connection successful' : 'Connection failed',
                'response' => $response->body()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage()
            ];
        }
    }
}
