<?php

namespace App\Services\AI;

use App\Contracts\Services\AIServiceInterface;
use App\Exceptions\AIServiceException;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService implements AIServiceInterface
{
    protected string $baseUrl;
    protected string $model;
    protected int $maxTokens;

    public function __construct()
    {
        $this->baseUrl = config('services.ai.base_url');
        $this->model = config('services.ai.model');
        $this->maxTokens = config('services.ai.max_tokens');
    }

    public function chat(array $messages, Doctor $doctor, ?int $maxTokens = null): string
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');

        if (empty($apiKey)) {
            throw new AIServiceException('مفتاح API الخاص بالذكاء الاصطناعي مفقود.');
        }

        // Prepend system prompt
        $systemPrompt = AIPromptBuilder::buildSystemPrompt($doctor);
        array_unshift($messages, [
            'role' => 'system',
            'content' => $systemPrompt
        ]);

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'max_tokens' => $maxTokens ?? $this->maxTokens,
            'temperature' => 0.7,
        ];

        return $this->sendRequest($apiKey, $payload);
    }

    public function analyzeFollowUp(string $patientReply, string $medicalSummary, Doctor $doctor): array
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');

        $prompt = AIPromptBuilder::buildFollowUpAnalysisPrompt($patientReply, $medicalSummary);

        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'أنت مساعد طبي ذكي متخصص في تحليل ردود المرضى. يجب أن ترد دائماً بتنسيق JSON صالح يحتوي على مفتاحين: risk_level (يجب أن يكون normal أو warning أو critical) و analysis (نص قصير يحلل حالة المريض).'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.2,
        ];

        try {
            $response = $this->sendRequest($apiKey, $payload);
            return json_decode($response, true) ?? ['risk_level' => 'normal', 'analysis' => 'فشل التحليل'];
        } catch (\Exception $e) {
            Log::error('AI FollowUp Analysis failed: ' . $e->getMessage());
            return [
                'risk_level' => 'warning',
                'analysis' => 'يحتاج لمراجعة الطبيب (فشل التحليل الآلي)',
            ];
        }
    }

    public function generatePatientSummary(Patient $patient, Doctor $doctor): string
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');
        
        // Fetch historical data
        $patient->load(['medicalInfo', 'conditions', 'prescriptions']);
        $history = json_encode([
            'demographics' => $patient->only(['age', 'gender', 'blood_type']),
            'conditions' => $patient->conditions->pluck('value', 'type'),
            'medical_info' => $patient->medicalInfo?->toArray() ?? [],
        ], JSON_UNESCAPED_UNICODE);

        $prompt = "قم بإنشاء ملخص طبي احترافي وموجز لحالة هذا المريض بناءً على البيانات التالية. يجب أن يكون الملخص باللغة العربية وموجهاً للطبيب المعالج ليقرأه قبل دخول المريض للعيادة:\n\n" . $history;

        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'أنت طبيب استشاري تقوم بإعداد ملخص حالة سريع للطبيب المعالج.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.3,
        ];

        return $this->sendRequest($apiKey, $payload);
    }

    protected function sendRequest(string $apiKey, array $payload): string
    {
        $url = rtrim($this->baseUrl, '/') . '/chat/completions';

        $response = Http::withToken($apiKey)
            ->withHeaders([
                'HTTP-Referer' => config('app.url', 'http://localhost'),
                'X-Title' => config('app.name', 'AI Clinic Assistant'),
            ])
            ->timeout(60)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::channel('ai')->error('AI API Request failed', [
                'status' => $response->status(),
                'response' => $response->json(),
            ]);
            throw new AIServiceException('فشل الاتصال بخدمة الذكاء الاصطناعي.');
        }

        $data = $response->json();
        
        return $data['choices'][0]['message']['content'] ?? '';
    }
}
