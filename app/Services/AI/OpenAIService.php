<?php

namespace App\Services\AI;

use App\Contracts\Services\AIServiceInterface;
use App\Exceptions\AIServiceException;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Cache;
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
            'content' => $systemPrompt,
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
                ['role' => 'system', 'content' => 'You are a medical AI assistant. Always respond in valid JSON with keys: risk_level (normal|warning|critical) and analysis (brief text). Match the language of the patient data. Return ONLY valid JSON, no markdown.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.2,
        ];

        try {
            $response = $this->sendRequest($apiKey, $payload);

            return $this->extractJson($response) ?? ['risk_level' => 'normal', 'analysis' => 'فشل التحليل'];
        } catch (\Exception $e) {
            Log::error('AI FollowUp Analysis failed: '.$e->getMessage());

            return [
                'risk_level' => 'warning',
                'analysis' => 'يحتاج لمراجعة الطبيب (فشل التحليل الآلي)',
            ];
        }
    }

    public function generatePatientSummary(Patient $patient, Doctor $doctor): string
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');

        $patient->load(['medicalInfo', 'conditions', 'prescriptions', 'radiologies', 'physioSessions', 'nutritionSessions']);
        $patientData = $this->buildPatientData($patient);

        $prompt = AIPromptBuilder::buildDoctorReviewPrompt($patientData);

        // Cache the patient summary for 5 minutes to avoid repeated AI calls for the same patient/doctor combo
        $cacheKey = "ai:patient_summary:{$patient->id}:{$doctor->id}";
        $summary = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($apiKey, $prompt) {
            $payload = [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a senior consultant physician. Always respond in valid JSON with keys: summary, risk_factors, contraindicated_medications, warnings, recommendations. Match the language of the patient data. Return ONLY valid JSON, no markdown. Be concise.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'max_tokens' => 800,
                'temperature' => 0.15,
            ];

            return $this->sendRequest($apiKey, $payload);
        });

        return $summary;
    }

    /**
     * @return array{is_safe: bool, risk_level: string, alerts: array<int, array{type: string, message: string, severity: string}>, alternatives: array<int, string>, notes: string}
     */
    public function checkPrescriptionSafety(string $medicationName, Patient $patient, Doctor $doctor): array
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');

        $patient->load(['medicalInfo', 'conditions', 'prescriptions']);
        $patientData = $this->buildPatientData($patient);

        $prompt = AIPromptBuilder::buildPrescriptionCheckPrompt($medicationName, $patientData);

        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a clinical pharmacist. Always respond in valid JSON with keys: is_safe (bool), risk_level (safe|warning|critical), alerts (array), alternatives (array), notes (string). Match the language of the patient data. Return ONLY valid JSON, no markdown. Be concise.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_tokens' => 500,
            'temperature' => 0.1,
        ];

        try {
            $response = $this->sendRequest($apiKey, $payload);

            return $this->extractJson($response) ?? [
                'is_safe' => true,
                'risk_level' => 'safe',
                'alerts' => [],
                'alternatives' => [],
                'notes' => 'فشل تحليل الاستجابة',
            ];
        } catch (\Exception $e) {
            Log::error('AI Prescription Safety Check failed: '.$e->getMessage());

            return [
                'is_safe' => true,
                'risk_level' => 'safe',
                'alerts' => [],
                'alternatives' => [],
                'notes' => 'فشل الفحص الآلي — يرجى المراجعة يدوياً',
            ];
        }
    }

    /**
     * Build comprehensive patient data array for AI prompts.
     * Includes specialty-specific data (dental, physio, nutrition) and radiology.
     *
     * @return array<string, mixed>
     */
    protected function buildPatientData(Patient $patient): array
    {
        $medicalInfo = $patient->medicalInfo;

        $data = [
            'name' => $patient->name,
            'age' => $patient->age,
            'gender' => $patient->gender,
            'blood_type' => $patient->blood_type,

            // Core medical history
            'chronic_diseases' => $medicalInfo?->chronic_diseases ?? [],
            'allergies' => $medicalInfo?->allergies ?? [],
            'current_medications' => $medicalInfo?->current_medications ?? [],
            'previous_surgeries' => $medicalInfo?->previous_surgeries ?? [],
            'medical_conditions' => $medicalInfo?->medical_conditions ?? [],
            'family_medical_history' => $medicalInfo?->family_medical_history ?? '',

            // Lifestyle
            'smoking_status' => $medicalInfo?->smoking_status,
            'exercise_frequency' => $medicalInfo?->exercise_frequency,
            'alcohol_use' => $medicalInfo?->alcohol_use,

            // Conditions tags
            'conditions' => $patient->conditions->pluck('value', 'type')->toArray(),

            // Recent prescriptions (limited to reduce token usage)
            'recent_prescriptions' => $patient->prescriptions()
                ->latest()
                ->take(10)
                ->get(['medication_name', 'dosage', 'frequency', 'prescription_date'])
                ->toArray(),

            // Radiology summaries (limited to reduce token usage)
            'recent_radiologies' => $patient->radiologies()
                ->latest('radiology_date')
                ->take(3)
                ->get(['type', 'title', 'result', 'status', 'radiology_date'])
                ->toArray(),
        ];

        // 🦷 Dental history
        if (! empty($medicalInfo?->dental_history)) {
            $data['dental_history'] = $medicalInfo->dental_history;
        }

        // 🏋️ Physiotherapy history
        if (! empty($medicalInfo?->physio_chief_complaint)) {
            $data['physio_history'] = [
                'chief_complaint' => $medicalInfo->physio_chief_complaint,
                'injury_date' => $medicalInfo->physio_injury_date?->format('Y-m-d'),
                'previous_treatments' => $medicalInfo->physio_previous_treatments,
            ];
        }

        // Physio sessions trend
        $physioSessions = $patient->physioSessions ?? collect();
        if ($physioSessions->isNotEmpty()) {
            $lastSession = $physioSessions->last();
            $data['physio_sessions_summary'] = [
                'total_sessions' => $physioSessions->count(),
                'latest_pain_scale' => $lastSession->pain_scale,
                'latest_progress' => $lastSession->patient_progress,
                'latest_goals' => $lastSession->goals,
            ];
        }

        // 🥗 Nutrition history
        if (! empty($medicalInfo?->nutrition_goal)) {
            $data['nutrition_history'] = [
                'goal' => $medicalInfo->nutrition_goal,
                'dietary_restrictions' => $medicalInfo->nutrition_dietary_restrictions ?? [],
                'food_allergies' => $medicalInfo->nutrition_food_allergies ?? [],
            ];
        }

        // Nutrition sessions trend
        $nutritionSessions = $patient->nutritionSessions ?? collect();
        if ($nutritionSessions->isNotEmpty()) {
            $firstSession = $nutritionSessions->first();
            $lastSession = $nutritionSessions->last();
            $data['nutrition_sessions_summary'] = [
                'total_sessions' => $nutritionSessions->count(),
                'starting_weight' => $firstSession->weight,
                'latest_weight' => $lastSession->weight,
                'latest_bmi' => $lastSession->bmi,
                'bmi_status' => $lastSession->bmi_status,
                'latest_goals' => $lastSession->goals,
            ];
        }

        return $data;
    }

    protected function sendRequest(string $apiKey, array $payload): string
    {
        $url = rtrim($this->baseUrl, '/').'/chat/completions';

        $response = Http::withToken($apiKey)
            ->withHeaders([
                'HTTP-Referer' => config('app.url', 'http://localhost'),
                'X-Title' => config('app.name', 'AI Clinic Assistant'),
            ])
            ->connectTimeout(15)
            ->timeout(120)
            ->post($url, $payload);

        if ($response->failed()) {
            $status = $response->status();
            $body = $response->json();
            $errorMsg = $body['error']['message'] ?? ($body['message'] ?? 'Unknown error');

            Log::channel('ai')->error('AI API Request failed', [
                'status' => $status,
                'error_message' => $errorMsg,
                'response' => $body,
            ]);

            throw new AIServiceException("فشل الاتصال بخدمة الذكاء الاصطناعي (HTTP {$status}): {$errorMsg}");
        }

        $data = $response->json();

        return $data['choices'][0]['message']['content'] ?? '';
    }

    /**
     * Extract JSON from AI response, handling markdown code blocks.
     *
     * @return array<string, mixed>|null
     */
    protected function extractJson(string $response): ?array
    {
        // Try direct JSON parse first
        $decoded = json_decode($response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Handle markdown code blocks (```json ... ```)
        if (preg_match('/```(?:json)?\s*\n?([\s\S]*?)\n?\s*```/', $response, $matches)) {
            $decoded = json_decode(trim($matches[1]), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        // Try to find JSON object in the response
        if (preg_match('/\{[\s\S]*\}/', $response, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
