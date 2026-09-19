<?php

namespace App\Services\AI;

use App\Contracts\Services\AIServiceInterface;
use App\Exceptions\AIServiceException;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\HealthRisk\HealthRiskEngineService;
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

    public function generateComprehensiveInsight(Patient $patient, Doctor $doctor): string
    {
        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');

        if (empty($apiKey)) {
            throw new AIServiceException('مفتاح API الخاص بالذكاء الاصطناعي مفقود.');
        }

        $patient->load([
            'medicalInfo',
            'conditions',
            'prescriptions',
            'radiologies.files',
            'medicalRequests',
            'physioSessions',
            'nutritionSessions',
            'appointments',
        ]);

        $patientData = $this->buildPatientData($patient);
        $prompt = AIPromptBuilder::buildComprehensiveDoctorReviewPrompt($patientData);

        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a senior consultant physician assistant AI. Always respond in valid JSON matching the exact schema specified in the user prompt. Respond in Arabic. Return ONLY valid JSON, no markdown code block wrappers.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_tokens' => 1000,
            'temperature' => 0.15,
        ];

        return $this->sendRequest($apiKey, $payload);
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
            'max_tokens' => 1000,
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
            'age' => $patient->computed_age ?? $patient->age,
            'gender' => $patient->gender,
            'blood_type' => $patient->blood_type,

            // Core medical history
            'chronic_diseases' => $patient->all_chronic_diseases,
            'allergies' => $patient->all_allergies,
            'current_medications' => $patient->all_medications,
            'previous_surgeries' => $medicalInfo?->previous_surgeries ?? [],
            'medical_conditions' => $medicalInfo?->medical_conditions ?? [],
            'family_medical_history' => $medicalInfo?->family_medical_history ?? '',

            // Lifestyle
            'smoking_status' => $medicalInfo?->smoking_status,
            'exercise_frequency' => $medicalInfo?->exercise_frequency,
            'alcohol_use' => $medicalInfo?->alcohol_use,

            // Deterministic Health Risk Engine Findings
            'rule_engine_risk_findings' => app(HealthRiskEngineService::class)->analyze($patient)->map(fn ($f) => [
                'rule_code' => $f->ruleCode,
                'finding' => $f->findingTextAr,
                'risk' => $f->potentialRiskAr,
                'action' => $f->monitoringActionAr,
                'severity' => $f->severityLevel,
                'interval' => $f->monitoringInterval ? "{$f->monitoringInterval} {$f->monitoringIntervalUnit}" : null,
            ])->toArray(),

            // Conditions tags
            'conditions' => $patient->conditions->pluck('value', 'type')->toArray(),

            // All Prescriptions
            'all_prescriptions' => $patient->prescriptions()
                ->latest('prescription_date')
                ->take(20)
                ->get(['medication_name', 'dosage', 'frequency', 'duration', 'instructions', 'prescription_date'])
                ->map(fn ($rx) => [
                    'medication_name' => $rx->medication_name,
                    'dosage' => $rx->dosage,
                    'frequency' => $rx->frequency,
                    'duration' => $rx->duration,
                    'instructions' => $rx->instructions,
                    'prescription_date' => $rx->prescription_date?->format('Y-m-d'),
                ])
                ->toArray(),

            // All Radiology & Lab Tests
            'all_radiologies' => $patient->radiologies()
                ->withCount('files')
                ->latest('radiology_date')
                ->take(15)
                ->get()
                ->map(fn ($r) => [
                    'title' => $r->title,
                    'type' => $r->type?->value ?? $r->type,
                    'type_label' => $r->type_label ?? $r->type,
                    'body_part' => $r->body_part,
                    'radiology_date' => $r->radiology_date?->format('Y-m-d'),
                    'result' => $r->result,
                    'notes' => $r->notes,
                    'status' => $r->status?->value ?? $r->status,
                    'doctor_note' => $r->doctor_note,
                    'files_count' => $r->files_count,
                ])
                ->toArray(),

            // External Medical Requests (service providers)
            'medical_requests' => $patient->medicalRequests()
                ->latest()
                ->take(10)
                ->get()
                ->map(fn ($mr) => [
                    'request_type' => $mr->request_type,
                    'title' => $mr->title,
                    'description' => $mr->description,
                    'clinical_info' => $mr->clinical_info,
                    'priority' => $mr->priority?->value ?? $mr->priority,
                    'status' => $mr->status?->value ?? $mr->status,
                    'result_summary' => $mr->result_summary,
                    'center_notes' => $mr->center_notes,
                    'doctor_notes' => $mr->doctor_notes,
                ])
                ->toArray(),

            // Appointments & Diagnoses
            'recent_appointments' => $patient->appointments()
                ->latest('appointment_date')
                ->take(10)
                ->get(['appointment_date', 'type', 'chief_complaint', 'diagnosis', 'doctor_notes', 'status'])
                ->map(fn ($apt) => [
                    'date' => $apt->appointment_date?->format('Y-m-d'),
                    'type' => $apt->type,
                    'chief_complaint' => $apt->chief_complaint,
                    'diagnosis' => $apt->diagnosis,
                    'doctor_notes' => $apt->doctor_notes,
                    'status' => $apt->status,
                ])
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

        // When using OpenRouter, disable excessive reasoning tokens so models generate direct content
        // rather than exhausting all max_tokens inside thinking/reasoning blocks
        if (str_contains($this->baseUrl, 'openrouter.ai') && ! isset($payload['reasoning'])) {
            $payload['reasoning'] = ['effort' => 'none'];
        }

        $response = Http::withToken($apiKey)
            ->withHeaders([
                'HTTP-Referer' => config('app.url', 'http://localhost'),
                'X-Title' => config('app.name', 'AI Clinic Assistant'),
            ])
            ->connectTimeout(15)
            ->timeout(60)
            ->post($url, $payload);

        if ($response->failed()) {
            $status = $response->status();
            $body = $response->json();
            $errorMsg = $body['error']['message'] ?? ($body['message'] ?? 'Unknown error');

            // Fallback to free working model if OpenRouter returns credit or model error (HTTP 402, 404, 429)
            if (($status === 402 || $status === 404 || $status === 429) && ($payload['model'] ?? '') !== 'inclusionai/ling-3.0-flash-sante:free' && str_contains($this->baseUrl, 'openrouter.ai')) {
                Log::channel('ai')->info('Retrying AI request with inclusionai/ling-3.0-flash-sante:free fallback...');
                $payload['model'] = 'inclusionai/ling-3.0-flash-sante:free';
                if (isset($payload['max_tokens'])) {
                    $payload['max_tokens'] = max(1000, (int) $payload['max_tokens']);
                }
                $payload['reasoning'] = ['effort' => 'none'];
                $response = Http::withToken($apiKey)
                    ->withHeaders([
                        'HTTP-Referer' => config('app.url', 'http://localhost'),
                        'X-Title' => config('app.name', 'AI Clinic Assistant'),
                    ])
                    ->connectTimeout(15)
                    ->timeout(120)
                    ->post($url, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $choice = $data['choices'][0]['message'] ?? [];
                    $content = $choice['content'] ?? '';
                    if (empty($content) && ! empty($choice['reasoning'])) {
                        $content = $choice['reasoning'];
                    }
                    $content = preg_replace('/<think>[\s\S]*?<\/think>\s*/i', '', (string) $content);

                    return trim($content);
                }

                $status = $response->status();
                $body = $response->json();
                $errorMsg = $body['error']['message'] ?? ($body['message'] ?? 'Unknown error');
            }

            Log::channel('ai')->error('AI API Request failed', [
                'status' => $status,
                'error_message' => $errorMsg,
                'response' => $body,
            ]);

            throw new AIServiceException("فشل الاتصال بخدمة الذكاء الاصطناعي (HTTP {$status}): {$errorMsg}");
        }

        $data = $response->json();
        $choice = $data['choices'][0]['message'] ?? [];
        $content = $choice['content'] ?? '';
        if (empty($content) && ! empty($choice['reasoning'])) {
            $content = $choice['reasoning'];
        }
        $content = preg_replace('/<think>[\s\S]*?<\/think>\s*/i', '', (string) $content);

        return trim($content);
    }

    /**
     * Extract JSON from AI response, handling markdown code blocks and repairing truncated JSON.
     *
     * @return array<string, mixed>|null
     */
    public static function extractJson(string $response): ?array
    {
        // Try direct JSON parse first
        $decoded = json_decode($response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $json = $response;

        // Handle markdown code blocks (```json ... ```)
        if (preg_match('/```(?:json)?\s*\n?([\s\S]*?)\n?\s*```/', $json, $matches)) {
            $json = trim($matches[1]);
        } elseif (preg_match('/\{[\s\S]*/', $json, $matches)) {
            $json = trim($matches[0]);
        }

        $decoded = json_decode($json, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Repair truncated JSON (close unclosed quotes, brackets, and braces)
        $len = strlen($json);
        $inString = false;
        $stack = [];
        $repaired = '';

        for ($i = 0; $i < $len; $i++) {
            $ch = $json[$i];
            if ($ch === '"' && ($i === 0 || $json[$i - 1] !== '\\')) {
                $inString = ! $inString;
            }

            if (! $inString) {
                if ($ch === '{' || $ch === '[') {
                    $stack[] = $ch === '{' ? '}' : ']';
                } elseif ($ch === '}' || $ch === ']') {
                    array_pop($stack);
                }
            }
            $repaired .= $ch;
        }

        if ($inString) {
            $repaired .= '"';
        }

        while (! empty($stack)) {
            $repaired .= array_pop($stack);
        }

        $decoded = json_decode($repaired, true);

        return is_array($decoded) ? $decoded : null;
    }
}
