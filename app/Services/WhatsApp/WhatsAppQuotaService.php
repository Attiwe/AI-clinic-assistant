<?php

namespace App\Services\WhatsApp;

use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\WhatsappQuota;
use Illuminate\Support\Facades\Log;

class WhatsAppQuotaService
{
    protected const WARNING_THRESHOLD = 100;

    /**
     * Check if a doctor can still send messages within the free quota.
     */
    public function canSendMessage(Doctor $doctor): bool
    {
        $quota = $this->getQuotaForCurrentMonth($doctor);

        return ! $quota->isExhausted();
    }

    /**
     * Record a sent message and check quota thresholds.
     */
    public function recordMessageSent(Doctor $doctor): void
    {
        $quota = $this->getQuotaForCurrentMonth($doctor);
        $quota->increment('messages_sent');
        $quota->refresh();

        $this->checkAndAlertQuota($doctor, $quota);
    }

    /**
     * Check quota thresholds and send alerts when approaching limits.
     *
     * - At 900 sent (100 remaining): Warning notification
     * - At 1000 sent (0 remaining): Critical notification
     */
    public function checkAndAlertQuota(Doctor $doctor, ?WhatsappQuota $quota = null): void
    {
        $quota ??= $this->getQuotaForCurrentMonth($doctor);

        // Warning alert: near limit (100 remaining)
        if ($quota->isNearLimit() && ! $quota->warning_sent) {
            DoctorNotification::create([
                'doctor_id' => $doctor->id,
                'type' => 'whatsapp_quota_warning',
                'title' => '⚠️ رسائل واتساب — اقتربت من الحد المجاني',
                'body' => "باقي {$quota->remaining()} رسالة من الحصة المجانية الشهرية ({$quota->monthly_limit} رسالة). بعد نفاد الحصة، هيتم إيقاف الإرسال التلقائي للرسائل.",
                'data' => [
                    'quota_id' => $quota->id,
                    'messages_sent' => $quota->messages_sent,
                    'remaining' => $quota->remaining(),
                ],
                'priority' => 'high',
            ]);

            $quota->update(['warning_sent' => true]);

            Log::channel('whatsapp')->warning("Doctor {$doctor->id} approaching WhatsApp quota limit. Remaining: {$quota->remaining()}");
        }

        // Critical alert: limit reached
        if ($quota->isExhausted() && ! $quota->limit_reached_sent) {
            DoctorNotification::create([
                'doctor_id' => $doctor->id,
                'type' => 'whatsapp_quota_exhausted',
                'title' => '🔴 رسائل واتساب — نفدت الحصة المجانية الشهرية',
                'body' => "تم استخدام كل الـ {$quota->monthly_limit} رسالة المجانية لهذا الشهر. تم إيقاف الإرسال التلقائي. الحصة هتتجدد تلقائياً أول الشهر الجاي.",
                'data' => [
                    'quota_id' => $quota->id,
                    'messages_sent' => $quota->messages_sent,
                    'monthly_limit' => $quota->monthly_limit,
                ],
                'priority' => 'critical',
            ]);

            $quota->update(['limit_reached_sent' => true]);

            Log::channel('whatsapp')->error("Doctor {$doctor->id} reached WhatsApp quota limit ({$quota->monthly_limit}).");
        }
    }

    /**
     * Get or create the quota record for the current month.
     */
    public function getQuotaForCurrentMonth(Doctor $doctor): WhatsappQuota
    {
        return WhatsappQuota::firstOrCreate(
            [
                'doctor_id' => $doctor->id,
                'year' => now()->year,
                'month' => now()->month,
            ],
            [
                'messages_sent' => 0,
                'monthly_limit' => 1000,
                'warning_sent' => false,
                'limit_reached_sent' => false,
            ]
        );
    }

    /**
     * Get usage statistics for a doctor's current month.
     *
     * @return array{messages_sent: int, monthly_limit: int, remaining: int, usage_percentage: float, is_near_limit: bool, is_exhausted: bool}
     */
    public function getUsageStats(Doctor $doctor): array
    {
        $quota = $this->getQuotaForCurrentMonth($doctor);

        return [
            'messages_sent' => $quota->messages_sent,
            'monthly_limit' => $quota->monthly_limit,
            'remaining' => $quota->remaining(),
            'usage_percentage' => $quota->usagePercentage(),
            'is_near_limit' => $quota->isNearLimit(),
            'is_exhausted' => $quota->isExhausted(),
        ];
    }
}
