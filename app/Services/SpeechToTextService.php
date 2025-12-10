<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class SpeechToTextService
{
    protected $client;
    protected $apiUrl;
    protected $audioFormatService;

    public function __construct(AudioFormatService $audioFormatService = null)
    {
        $this->client = new Client();
        $this->apiUrl = env('SPEECH_TO_TEXT_API_URL', 'https://transcriptor.kingtrucksa.com');
        $this->audioFormatService = $audioFormatService ?? new AudioFormatService();
    }

    public function transcribe($audioFile, $language = 'en-US')
    {
        $convertedFile = null;

        try {
            if (!file_exists($audioFile)) {
                throw new \Exception('Audio file not found: ' . $audioFile);
            }

            $fileExtension = pathinfo($audioFile, PATHINFO_EXTENSION);
            Log::info("Transcribing audio file with format: {$fileExtension}");

            if (strtolower($fileExtension) === 'webm' || !$this->audioFormatService->isFormatSupported($fileExtension)) {
                Log::info("Audio format {$fileExtension} needs conversion to MP3");

                try {
                    $convertedFile = $this->audioFormatService->convertToCompatibleFormat($audioFile, 'mp3');

                    if (!$convertedFile) {
                        $depStatus = $this->audioFormatService->verifyFFmpegDependencies();
                        throw new \Exception($depStatus['message']);
                    }

                    $audioFileToUse = $convertedFile;
                } catch (\Exception $conversionException) {
                    Log::error('Audio conversion failed', [
                        'file' => $audioFile,
                        'format' => $fileExtension,
                        'error' => $conversionException->getMessage()
                    ]);

                    return [
                        'success' => false,
                        'error' => 'Failed to process audio file: ' . $conversionException->getMessage()
                    ];
                }
            } else {
                $audioFileToUse = $audioFile;
            }

            $response = $this->client->post($this->apiUrl . '/api/transcribe', [
                'multipart' => [
                    [
                        'name' => 'audio',
                        'contents' => fopen($audioFileToUse, 'r'),
                        'filename' => basename($audioFileToUse)
                    ],
                    [
                        'name' => 'language',
                        'contents' => $language
                    ]
                ],
                'timeout' => 30,
                'connect_timeout' => 10,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            return $result;

        } catch (GuzzleException $e) {
            Log::error('Speech to text transcription error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Transcription service error: ' . $e->getMessage()
            ];
        } catch (\Exception $e) {
            Log::error('Unexpected error during transcription: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error: ' . $e->getMessage()
            ];
        } finally {
            if ($convertedFile && file_exists($convertedFile)) {
                $this->audioFormatService->cleanupFile($convertedFile);
            }
        }
    }

    public function getSupportedLanguages()
    {
        try {
            $response = $this->client->get($this->apiUrl . '/api/languages', [
                'timeout' => 10,
                'connect_timeout' => 5,
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data ?? [];

        } catch (GuzzleException $e) {
            Log::error('Failed to fetch supported languages: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            Log::error('Unexpected error fetching languages: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function healthCheck()
    {
        try {
            $response = $this->client->get($this->apiUrl . '/api/health', [
                'timeout' => 5,
                'connect_timeout' => 3,
            ]);

            return json_decode($response->getBody()->getContents(), true);

        } catch (GuzzleException $e) {
            Log::error('API health check failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
