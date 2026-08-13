<?php

namespace App\Services\AI;

use App\Models\Doctor;
use App\Models\RadiologyFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiVisionLabService
{
    protected string $baseUrl;
    protected string $model;

    public function __construct()
    {
        $this->baseUrl = config('services.ai.base_url', 'https://openrouter.ai/api/v1');
        // Use a vision-capable model
        $this->model = 'google/gemini-2.5-flash';
    }

    /**
     * Analyze uploaded lab or radiology image/file and extract structured data.
     */
    public function analyzeFile(RadiologyFile $file, Doctor $doctor): array
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');
        if (empty($apiKey)) {
            return ['error' => 'API Key is missing'];
        }

        $filePath = storage_path('app/public/' . $file->file_path);
        if (!file_exists($filePath)) {
            // Try direct public path
            $filePath = public_path('storage/' . $file->file_path);
        }

        if (!file_exists($filePath)) {
            return ['error' => 'File not found on disk'];
        }

        $mimeType = mime_content_type($filePath) ?: 'image/jpeg';
        $fileData = base64_encode(file_get_contents($filePath));

        $prompt = "Analyze this medical lab test or radiology image. Extract all clinical measurements, numerical values, lab parameters, and the radiologist/pathologist impression or summary. Return ONLY valid JSON in this format:
        {
          \"test_name\": \"name of test\",
          \"parameters\": [{\"name\": \"Parameter\", \"value\": \"120\", \"unit\": \"mg/dL\", \"status\": \"normal|high|low\"}],
          \"impression\": \"summary of findings\",
          \"clinical_significance\": \"brief explanation\"
        }";

        $payload = [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => $prompt
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => "data:{$mimeType};base64,{$fileData}"
                            ]
                        ]
                    ]
                ]
            ],
            'max_tokens' => 1000,
        ];

        try {
            $response = Http::withToken($apiKey)
                ->timeout(60)
                ->post(rtrim($this->baseUrl, '/') . '/chat/completions', $payload);

            if ($response->failed()) {
                Log::error('AI Vision OCR failed: ' . $response->body());
                return ['error' => 'AI Vision request failed'];
            }

            $content = $response->json('choices.0.message.content', '');
            
            // Extract JSON
            if (preg_match('/```(?:json)?\s*\n?([\s\S]*?)\n?\s*```/', $content, $matches)) {
                $decoded = json_decode(trim($matches[1]), true);
                if (is_array($decoded)) return $decoded;
            }

            $decoded = json_decode($content, true);
            return is_array($decoded) ? $decoded : ['raw_result' => $content];

        } catch (\Exception $e) {
            Log::error('AI Vision Exception: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
}
