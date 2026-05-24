<?php

namespace App\Services\AI;

use App\Models\AiConversation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Str;

class AIConversationManager
{
    private array $emergencyKeywords = [
        'ألم شديد', 'نزيف', 'حريق', 'طلق', 'ولادة', 'إغماء', 'تشنجات',
        'صعوبة في التنفس', 'ضيق تنفس', 'اختناق', 'توقف قلب', 'سكتة',
        'شلل', 'غيبوبة', 'تسمم', 'جرح عميق', 'كسر', 'حروق', 'صعقة',
        'غرق', 'انتحار', 'حالة خطيرة', 'طوارئ', 'إسعاف', 'مستعجل جداً',
        'ألم في الصدر', 'heart attack', 'emergency', 'bleeding',
        'unconscious', 'seizure', 'stroke', 'poisoning',
    ];

    private array $escalationTriggers = [
        'مش عارف', 'مش قادر', 'مش عاجبني', 'عايز الدكتور',
        'كلم الدكتور', 'دكتور محدد', 'شكوى',
        'مش راضي', 'زعلان', 'غضبان',
    ];

    private array $bookingTriggers = [
        'احجز لي', 'عايز احجز', 'حجز', 'ميعاد', 'عايز اتابع',
        'عايز كشف', 'عاوز احجز', 'عايزة احجز', 'محتاج موعد',
        'محتاجة موعد', 'حجزلي', 'ابغى موعد', 'أبغى موعد',
        'موعد جديد', 'بوك', 'booking', 'book',
    ];

    public function detectEmergency(string $message): bool
    {
        $message = mb_strtolower(trim($message));

        foreach ($this->emergencyKeywords as $keyword) {
            if (mb_strpos($message, mb_strtolower($keyword)) !== false) {
                return true;
            }
        }

        return false;
    }

    public function needsEscalation(string $message): bool
    {
        $message = mb_strtolower(trim($message));

        foreach ($this->escalationTriggers as $trigger) {
            if (mb_strpos($message, mb_strtolower($trigger)) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the message is a booking/appointment request.
     */
    public function needsBooking(string $message): bool
    {
        $message = mb_strtolower(trim($message));

        foreach ($this->bookingTriggers as $trigger) {
            if (mb_strpos($message, mb_strtolower($trigger)) !== false) {
                return true;
            }
        }

        return false;
    }

    public function createSession(Doctor $doctor, Patient $patient, string $context = 'general'): AiConversation
    {
        return AiConversation::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'session_id' => (string) Str::uuid(),
            'context' => $context,
            'messages' => [],
            'resolved' => false,
            'escalated_to_human' => false,
            'started_at' => now(),
        ]);
    }

    public function addMessage(AiConversation $conversation, string $role, string $content): void
    {
        $messages = $conversation->messages ?? [];
        $messages[] = [
            'role' => $role,
            'content' => $content,
            'timestamp' => now()->toIso8601String(),
        ];

        $conversation->update(['messages' => $messages]);
    }

    public function escalateToHuman(AiConversation $conversation, string $reason): void
    {
        $conversation->update([
            'escalated_to_human' => true,
            'escalation_reason' => $reason,
            'resolved' => false,
        ]);
    }

    public function resolveConversation(AiConversation $conversation): void
    {
        $conversation->update([
            'resolved' => true,
            'ended_at' => now(),
        ]);
    }

    public function getRecentConversation(Doctor $doctor, Patient $patient): ?AiConversation
    {
        return AiConversation::where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->where('resolved', false)
            ->latest()
            ->first();
    }

    public function buildContextMessages(AiConversation $conversation, int $limit = 10): array
    {
        $messages = $conversation->messages ?? [];

        return collect($messages)
            ->sortBy('timestamp')
            ->take(-$limit)
            ->map(fn ($msg) => [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ])
            ->values()
            ->toArray();
    }
}
