<?php

namespace App\Services\AI;

use App\Contracts\Services\AIServiceInterface;
use App\Exceptions\AIServiceException;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ClaudeService implements AIServiceInterface
{
    protected string $model;

    protected int $maxTokens;

    public function __construct()
    {
        $this->model = config('services.ai.anthropic_model');
        $this->maxTokens = config('services.ai.max_tokens');
    }

    public function chat(array $messages, Doctor $doctor, ?int $maxTokens = null): string
    {
        $apiKey = $this->getApiKey($doctor);

        $systemPrompt = AIPromptBuilder::buildSystemPrompt($doctor);

        // Convert OpenAI-style messages to Claude format (separate system from messages)
        $claudeMessages = collect($messages)
            ->filter(fn ($msg) => $msg['role'] !== 'system')
            ->values()
            ->toArray();

        return $this->sendRequest($apiKey, $systemPrompt, $claudeMessages, $maxTokens ?? $this->maxTokens, 0.7);
    }

    public function analyzeFollowUp(string $patientReply, string $medicalSummary, Doctor $doctor): array
    {
        $apiKey = $this->getApiKey($doctor);

        $prompt = AIPromptBuilder::buildFollowUpAnalysisPrompt($patientReply, $medicalSummary);

        $systemPrompt = 'You are a medical AI assistant specialized in analyzing patient follow-up responses. Always respond in valid JSON with keys: risk_level (normal|warning|critical) and analysis (brief text). Match the language of the patient data — if Arabic, respond in Arabic; if English, respond in English.';

        try {
            $response = $this->sendRequest($apiKey, $systemPrompt, [
                ['role' => 'user', 'content' => $prompt],
            ], 500, 0.2);

            $parsed = $this->extractJson($response);

            return $parsed ?? ['risk_level' => 'normal', 'analysis' => 'فشل التحليل'];
        } catch (\Exception $e) {
            Log::error('Claude FollowUp Analysis failed: '.$e->getMessage());

            return [
                'risk_level' => 'warning',
                'analysis' => 'يحتاج لمراجعة الطبيب (فشل التحليل الآلي)',
            ];
        }
    }

    public function generatePatientSummary(Patient $patient, Doctor $doctor): string
    {
        $apiKey = $this->getApiKey($doctor);

        $patient->load(['medicalInfo', 'conditions', 'prescriptions', 'radiologies', 'physioSessions', 'nutritionSessions']);
        $patientData = $this->buildPatientData($patient);

        $prompt = AIPromptBuilder::buildDoctorReviewPrompt($patientData);

        $systemPrompt = 'You are a senior consultant physician preparing a comprehensive review for the treating doctor. Always respond in valid JSON with keys: summary, risk_factors, contraindicated_medications, warnings, recommendations. Match the language of the patient data — if the data is in Arabic, respond in Arabic; if in English, respond in English. Be concise but thorough.';

        return $this->sendRequest($apiKey, $systemPrompt, [
            ['role' => 'user', 'content' => $prompt],
        ], 2000, 0.2);
    }

    public function generateComprehensiveInsight(Patient $patient, Doctor $doctor): string
    {
        $apiKey = $this->getApiKey($doctor);

        $patient->load([
            'medicalInfo', 'conditions', 'prescriptions',
            'radiologies.files', 'medicalRequests',
            'physioSessions', 'nutritionSessions', 'appointments',
        ]);

        $patientData = $this->buildPatientData($patient);
        $prompt = AIPromptBuilder::buildComprehensiveDoctorReviewPrompt($patientData);

        $systemPrompt = 'You are a senior consultant physician assistant AI. Always respond in valid JSON matching the exact schema specified in the user prompt. Respond in Arabic. Return ONLY valid JSON, no markdown code block wrappers.';

        return $this->sendRequest($apiKey, $systemPrompt, [
            ['role' => 'user', 'content' => $prompt],
        ], 450, 0.15);
    }

    /**
     * @return array{is_safe: bool, risk_level: string, alerts: array<int, array{type: string, message: string, severity: string}>, alternatives: array<int, string>, notes: string}
     */
    public function checkPrescriptionSafety(string $medicationName, Patient $patient, Doctor $doctor): array
    {
        $apiKey = $this->getApiKey($doctor);

        $patient->load(['medicalInfo', 'conditions', 'prescriptions']);
        $patientData = $this->buildPatientData($patient);

        $prompt = AIPromptBuilder::buildPrescriptionCheckPrompt($medicationName, $patientData);

        $systemPrompt = 'You are a clinical pharmacist specialized in drug safety. Always respond in valid JSON with keys: is_safe (bool), risk_level (safe|warning|critical), alerts (array of {type, message, severity}), alternatives (array of strings), notes (string). Match the language of the patient data. Be precise and fast.';

        try {
            $response = $this->sendRequest($apiKey, $systemPrompt, [
                ['role' => 'user', 'content' => $prompt],
            ], 1000, 0.1);

            $parsed = $this->extractJson($response);

            return $parsed ?? [
                'is_safe' => true,
                'risk_level' => 'safe',
                'alerts' => [],
                'alternatives' => [],
                'notes' => 'فشل تحليل الاستجابة',
            ];
        } catch (\Exception $e) {
            Log::error('Claude Prescription Safety Check failed: '.$e->getMessage());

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

    protected function getApiKey(Doctor $doctor): string
    {
        $apiKey = $doctor->anthropic_api_key
            ?? config('services.ai.anthropic_key')
            ?? $doctor->openai_api_key
            ?? config('services.ai.api_key');

        if (empty($apiKey)) {
            throw new AIServiceException('مفتاح API الخاص بالذكاء الاصطناعي مفقود.');
        }

        return $apiKey;
    }

    protected function sendRequest(string $apiKey, string $systemPrompt, array $messages, int $maxTokens, float $temperature): string
    {
        $payload = [
            'model' => $this->model,
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
            'system' => $systemPrompt,
            'messages' => $messages,
        ];

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
            ->connectTimeout(15)
            ->timeout(120)
            ->post('https://api.anthropic.com/v1/messages', $payload);

        if ($response->failed()) {
            Log::channel('ai')->error('Claude API Request failed', [
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            throw new AIServiceException('فشل الاتصال بخدمة الذكاء الاصطناعي (Claude).');
        }

        $data = $response->json();

        // Claude returns content as an array of blocks
        $content = $data['content'][0]['text'] ?? '';

        return $content;
    }

    /**
     * Extract JSON from Claude response, handling markdown code blocks.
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

        // Claude sometimes wraps JSON in markdown code blocks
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
