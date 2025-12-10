<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class AudioFormatService
{
    private $supportedFormats = ['wav', 'mp3', 'ogg', 'flac', 'm4a', 'webm'];
    private $ffmpegPath = 'ffmpeg';
    private $ffprobePath = 'ffprobe';

    public function __construct()
    {
        $this->ffmpegPath = env('FFMPEG_PATH', 'ffmpeg');
        $this->ffprobePath = env('FFPROBE_PATH', 'ffprobe');
    }

    public function isFFmpegAvailable()
    {
        try {
            $process = new Process([$this->ffmpegPath, '-version']);
            $process->setTimeout(5);
            $process->run();

            if (!$process->isSuccessful()) {
                Log::warning('FFmpeg command failed: ' . $process->getErrorOutput());
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Log::warning('FFmpeg is not available: ' . $e->getMessage());
            return false;
        }
    }

    public function isFFprobeAvailable()
    {
        try {
            $process = new Process([$this->ffprobePath, '-version']);
            $process->setTimeout(5);
            $process->run();

            if (!$process->isSuccessful()) {
                Log::warning('FFprobe command failed: ' . $process->getErrorOutput());
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Log::warning('FFprobe is not available: ' . $e->getMessage());
            return false;
        }
    }

    public function verifyFFmpegDependencies()
    {
        $ffmpegAvailable = $this->isFFmpegAvailable();
        $ffprobeAvailable = $this->isFFprobeAvailable();

        return [
            'ffmpeg_available' => $ffmpegAvailable,
            'ffprobe_available' => $ffprobeAvailable,
            'all_available' => $ffmpegAvailable && $ffprobeAvailable,
            'message' => $this->getDependencyStatusMessage($ffmpegAvailable, $ffprobeAvailable)
        ];
    }

    private function getDependencyStatusMessage($ffmpegAvailable, $ffprobeAvailable)
    {
        $missing = [];

        if (!$ffmpegAvailable) {
            $missing[] = 'FFmpeg';
        }

        if (!$ffprobeAvailable) {
            $missing[] = 'FFprobe';
        }

        if (empty($missing)) {
            return 'All audio processing dependencies are available.';
        }

        return 'Missing audio processing dependencies: ' . implode(', ', $missing) .
            '. Please install FFmpeg on your system. ' .
            'Ubuntu/Debian: sudo apt-get install ffmpeg. ' .
            'macOS: brew install ffmpeg. ' .
            'Windows: Download from https://ffmpeg.org/download.html';
    }

    public function detectMimeType($filePath)
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $filePath);
        finfo_close($finfo);
        return $mime;
    }

    public function getFormatFromMime($mime)
    {
        $mimeMap = [
            'audio/wav' => 'wav',
            'audio/mpeg' => 'mp3',
            'audio/mp3' => 'mp3',
            'audio/ogg' => 'ogg',
            'audio/flac' => 'flac',
            'audio/x-m4a' => 'm4a',
            'audio/mp4' => 'm4a',
            'audio/webm' => 'webm',
            'audio/x-webm' => 'webm',
        ];

        return $mimeMap[$mime] ?? null;
    }

    public function getFileExtension($filePath)
    {
        return pathinfo($filePath, PATHINFO_EXTENSION);
    }

    public function isFormatSupported($format)
    {
        return in_array(strtolower($format), $this->supportedFormats);
    }

    public function convertToMP3($inputPath, $outputPath = null)
    {
        if (!$this->isFFmpegAvailable()) {
            $depStatus = $this->verifyFFmpegDependencies();
            Log::error('FFmpeg is not available for audio conversion', $depStatus);
            throw new \Exception($depStatus['message']);
        }

        if (!file_exists($inputPath)) {
            Log::error('Input audio file does not exist: ' . $inputPath);
            throw new \Exception('Input audio file not found: ' . $inputPath);
        }

        if (!$outputPath) {
            $outputPath = pathinfo($inputPath, PATHINFO_DIRNAME) . '/' .
                pathinfo($inputPath, PATHINFO_FILENAME) . '_converted.mp3';
        }

        try {
            $process = new Process([
                $this->ffmpegPath,
                '-i', $inputPath,
                '-c:a', 'libmp3lame',
                '-q:a', '4',
                '-y',
                $outputPath
            ]);

            $process->setTimeout(60);
            $process->run();

            if (!$process->isSuccessful()) {
                $errorOutput = $process->getErrorOutput();
                Log::error('FFmpeg conversion failed', [
                    'input' => $inputPath,
                    'output' => $outputPath,
                    'error' => $errorOutput
                ]);
                throw new \Exception('Audio conversion failed: ' . $errorOutput);
            }

            if (!file_exists($outputPath)) {
                Log::error('FFmpeg output file was not created: ' . $outputPath);
                throw new \Exception('Audio conversion completed but output file was not created.');
            }

            return $outputPath;

        } catch (ProcessFailedException $e) {
            Log::error('Audio conversion error', [
                'input' => $inputPath,
                'message' => $e->getMessage()
            ]);
            throw new \Exception('Audio conversion error: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Unexpected error during audio conversion', [
                'input' => $inputPath,
                'message' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function convertToWAV($inputPath, $outputPath = null)
    {
        if (!$this->isFFmpegAvailable()) {
            $depStatus = $this->verifyFFmpegDependencies();
            Log::error('FFmpeg is not available for audio conversion', $depStatus);
            throw new \Exception($depStatus['message']);
        }

        if (!file_exists($inputPath)) {
            Log::error('Input audio file does not exist: ' . $inputPath);
            throw new \Exception('Input audio file not found: ' . $inputPath);
        }

        if (!$outputPath) {
            $outputPath = pathinfo($inputPath, PATHINFO_DIRNAME) . '/' .
                pathinfo($inputPath, PATHINFO_FILENAME) . '_converted.wav';
        }

        try {
            $process = new Process([
                $this->ffmpegPath,
                '-i', $inputPath,
                '-acodec', 'pcm_s16le',
                '-ar', '16000',
                '-y',
                $outputPath
            ]);

            $process->setTimeout(60);
            $process->run();

            if (!$process->isSuccessful()) {
                $errorOutput = $process->getErrorOutput();
                Log::error('FFmpeg conversion failed', [
                    'input' => $inputPath,
                    'output' => $outputPath,
                    'error' => $errorOutput
                ]);
                throw new \Exception('Audio conversion failed: ' . $errorOutput);
            }

            if (!file_exists($outputPath)) {
                Log::error('FFmpeg output file was not created: ' . $outputPath);
                throw new \Exception('Audio conversion completed but output file was not created.');
            }

            return $outputPath;

        } catch (ProcessFailedException $e) {
            Log::error('Audio conversion error', [
                'input' => $inputPath,
                'message' => $e->getMessage()
            ]);
            throw new \Exception('Audio conversion error: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Unexpected error during audio conversion', [
                'input' => $inputPath,
                'message' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function convertToCompatibleFormat($inputPath, $targetFormat = 'mp3')
    {
        $currentFormat = $this->getFileExtension($inputPath);

        if ($this->isFormatSupported($currentFormat) && strtolower($currentFormat) !== 'webm') {
            return $inputPath;
        }

        Log::info("Converting audio from {$currentFormat} to {$targetFormat}");

        if (strtolower($targetFormat) === 'mp3') {
            return $this->convertToMP3($inputPath);
        } elseif (strtolower($targetFormat) === 'wav') {
            return $this->convertToWAV($inputPath);
        }

        return false;
    }

    public function cleanupFile($filePath)
    {
        if (file_exists($filePath)) {
            try {
                unlink($filePath);
                Log::info('Cleaned up temporary audio file: ' . $filePath);
                return true;
            } catch (\Exception $e) {
                Log::warning('Failed to cleanup audio file: ' . $e->getMessage());
                return false;
            }
        }
        return true;
    }

    public function getSupportedFormats()
    {
        return $this->supportedFormats;
    }
}
