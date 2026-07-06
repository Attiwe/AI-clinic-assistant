<?php

namespace App\Services;

use App\Contracts\Services\AIServiceInterface;
use App\Models\AiConversation;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\Patient;
use Illuminate\Support\Facades\Log;

class AiEscalationService
{
    /**
     * Emergency keywords for instant escalation (no AI call needed).
     * Includes MediCore emergency triggers for comprehensive safety coverage.
     *
     * @var array<int, string>
     */
    private array $emergencyKeywords = [
        // Arabic emergency terms
        'ألم شديد', 'نزيف', 'صعوبة في التنفس', 'ضيق تنفس', 'اختناق',
        'إغماء', 'فقدان وعي', 'تشنجات', 'غيبوبة', 'سكتة',
        'توقف قلب', 'ألم في الصدر', 'شلل', 'تسمم', 'حروق',
        'جرح عميق', 'حالة خطيرة', 'طوارئ', 'إسعاف',
        'مش قادر أتنفس', 'بنزف', 'وقعت', 'حادثة',
        'تدهور', 'الحالة ساءت', 'حالتي زادت', 'أسوأ',

        // Post-procedure deterioration
        'ورم زاد', 'الجرح فتح', 'صديد', 'حرارة عالية', 'سخونية عالية',
        'الألم مش بيروح', 'مش بتحسن', 'الحالة بتوحش',

        // MediCore: Anaphylaxis / Severe allergy
        'حساسية شديدة', 'صدمة حساسية', 'تورم الحلق', 'تورم الوجه',

        // MediCore: Stroke / Neurological
        'تنميل مفاجئ', 'ضعف مفاجئ', 'وشي اتلوى', 'مش قادر أتكلم',
        'فقدان النطق', 'شلل نصفي',

        // MediCore: Drug overdose
        'جرعة زيادة', 'أخدت جرعة كبيرة', 'جرعة مضاعفة', 'تسمم دوائي',

        // MediCore: Severe burns / trauma
        'حروق شديدة', 'حادث سير', 'إصابة بالغة', 'صدمة',

        // MediCore: Pregnancy emergencies
        'نزيف أثناء الحمل', 'طلق مبكر', 'ولادة مبكرة', 'مية الولادة نزلت',

        // MediCore: Mental health crisis
        'عايز أموت', 'بفكر في الانتحار', 'مش عايز أعيش',
        'عايز أأذي نفسي', 'بأذي نفسي',

        // English emergency terms
        'emergency', 'bleeding', 'unconscious', 'seizure', 'stroke',
        'heart attack', 'can\'t breathe', 'poisoning', 'severe pain',
        'chest pain', 'collapsed',

        // MediCore: English additions
        'anaphylaxis', 'facial drooping', 'drug overdose', 'overdose',
        'suicidal', 'self-harm', 'severe burns', 'pregnancy bleeding',
        'sudden weakness', 'sudden numbness', 'can\'t speak',
    ];

    /**
     * Layer 1: Keyword-based instant escalation detection (no API call).
     */
    public function detectEmergencyKeywords(string $message): bool
    {
        $message = mb_strtolower(trim($message));

        foreach ($this->emergencyKeywords as $keyword) {
            if (mb_strpos($message, mb_strtolower($keyword)) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Layer 2: AI-based escalation classification.
     * Returns true if the AI determines escalation is needed.
     *
     * @return array{should_escalate: bool, reason: string}
     */
    public function classifyWithAi(string $message, Doctor $doctor, AIServiceInterface $aiService): array
    {
        try {
            $classificationPrompt = $this->buildClassificationPrompt($message);

            $response = $aiService->chat([
                ['role' => 'user', 'content' => $classificationPrompt],
            ], $doctor, 200);

            // Try to parse JSON response
            $cleanResponse = $this->extractJson($response);

            if ($cleanResponse && isset($cleanResponse['action'])) {
                return [
                    'should_escalate' => $cleanResponse['action'] === 'escalate',
                    'reason' => $cleanResponse['reason'] ?? 'AI classification',
                ];
            }

            // If response contains "escalate" keyword, treat as escalation
            if (mb_stripos($response, 'escalate') !== false) {
                return ['should_escalate' => true, 'reason' => 'AI flagged for escalation'];
            }

            return ['should_escalate' => false, 'reason' => ''];
        } catch (\Exception $e) {
            Log::warning('AI escalation classification failed, defaulting to safe', [
                'error' => $e->getMessage(),
            ]);

            // On AI failure, don't escalate (avoid false positives)
            return ['should_escalate' => false, 'reason' => ''];
        }
    }

    /**
     * Execute escalation: notify doctor, mark conversation.
     */
    public function escalate(
        AiConversation $conversation,
        Patient $patient,
        Doctor $doctor,
        string $patientMessage,
        string $reason = ''
    ): void {
        // Mark conversation as escalated
        $conversation->update([
            'escalated_to_human' => true,
            'escalated_at' => now(),
            'escalation_reason' => $reason ?: 'أعراض تحتاج مراجعة طبية فورية',
        ]);

        // Also update the linked FollowUp record so it appears on the doctor's review queue
        if ($conversation->follow_up_id) {
            $conversation->followUp()->update([
                'status' => 'replied',
                'requires_doctor_review' => true,
                'patient_reply' => $patientMessage,
                'reply_received_at' => now(),
            ]);
        }

        // Create high-priority doctor notification
        DoctorNotification::withoutGlobalScopes()->create([
            'doctor_id' => $doctor->id,
            'type' => 'ai_escalation',
            'title' => 'حالة تحتاج مراجعة فورية',
            'body' => "المريض {$patient->name} أرسل رسالة تحتاج مراجعتك:\n\n\"{$patientMessage}\"\n\nالسبب: {$reason}",
            'data' => [
                'patient_id' => $patient->id,
                'conversation_id' => $conversation->id,
                'follow_up_id' => $conversation->follow_up_id,
                'patient_message' => mb_substr($patientMessage, 0, 500),
            ],
            'priority' => 'high',
        ]);

        Log::info('AI escalation triggered', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'reason' => $reason,
        ]);
    }

    /**
     * Build the classification prompt for AI escalation detection.
     */
    private function buildClassificationPrompt(string $message): string
    {
        return <<<PROMPT
صنّف الرسالة التالية من مريض: هل تحتاج تصعيد للطبيب أم يمكن الرد عليها بشكل آمن؟

الرسالة: "{$message}"

القواعد:
- "escalate" لو فيه: أعراض حادة، ألم شديد، نزيف، صعوبة تنفس، تدهور بعد عملية/إجراء، أعراض جديدة غير معتادة، طلب تغيير جرعة دواء، طلب تشخيص لعرض جديد، طلب بديل للعلاج أو الدواء، أي حاجة مش متأكد منها
- "respond" لو فيه: سؤال عادي عن موعد دواء، استفسار عن أعراض متوقعة ومعروفة، سؤال عن التغذية أو الراحة، سؤال عن الموعد القادم

رد بـ JSON فقط:
{"action": "respond" أو "escalate", "reason": "سبب القرار"}
PROMPT;
    }

    /**
     * Extract JSON from AI response.
     *
     * @return array<string, mixed>|null
     */
    private function extractJson(string $response): ?array
    {
        $decoded = json_decode($response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/```(?:json)?\s*\n?([\s\S]*?)\n?\s*```/', $response, $matches)) {
            $decoded = json_decode(trim($matches[1]), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        if (preg_match('/\{[\s\S]*\}/', $response, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
