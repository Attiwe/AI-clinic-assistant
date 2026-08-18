<?php

namespace App\Services;

use App\Enums\DoseStatus;
use App\Jobs\SendMedicationReminderPushJob;
use App\Jobs\SendMedicationReminderWhatsAppJob;
use App\Models\MedicationDoseLog;
use App\Models\PatientPortalMessage;
use Illuminate\Support\Facades\Log;

class DoseNotificationService
{
    /**
     * Dispatch due medication dose reminders.
     *
     * @return int Number of processed dose reminders
     */
    public function dispatchDueNotifications(): int
    {
        $processedCount = 0;

        // Query due doses in chunks to prevent memory bloat
        MedicationDoseLog::query()
            ->dueForNotification()
            ->with([
                'medicationSchedule' => function ($query) {
                    $query->withoutGlobalScopes()
                        ->with([
                            'patient.notificationPreference',
                            'patient.pushSubscriptions',
                            'doctor',
                        ]);
                },
            ])
            ->chunk(100, function ($doses) use (&$processedCount) {
                foreach ($doses as $dose) {
                    try {
                        $this->processDoseReminder($dose);
                        $processedCount++;
                    } catch (\Throwable $e) {
                        Log::channel('single')->error("Failed processing dose reminder ID {$dose->id}: ".$e->getMessage());
                    }
                }
            });

        return $processedCount;
    }

    /**
     * Process an individual due dose reminder across channels.
     */
    public function processDoseReminder(MedicationDoseLog $dose): void
    {
        $schedule = $dose->medicationSchedule;
        if (! $schedule || ! $schedule->is_active || ! $schedule->auto_remind) {
            return;
        }

        $patient = $schedule->patient;
        if (! $patient) {
            return;
        }

        $pref = $patient->notificationPreference;
        $webPushEnabled = $pref ? $pref->web_push_enabled : true;
        $whatsappEnabled = $pref ? $pref->whatsapp_reminders_enabled : false;
        $globalWhatsAppFlag = (bool) config('medication.whatsapp_reminders_enabled', false);

        $channelsUsed = [];

        // 1. Primary Free Channel: Web Push
        if ($webPushEnabled) {
            SendMedicationReminderPushJob::dispatch($dose);
            $channelsUsed[] = 'web_push';
        }

        // 2. Optional Secondary Channel: WhatsApp (Feature flag + Patient consent + Quota checks)
        if ($globalWhatsAppFlag && $whatsappEnabled && ! empty($patient->phone)) {
            SendMedicationReminderWhatsAppJob::dispatch($dose);
            $channelsUsed[] = 'whatsapp';
        }

        // 3. Record portal message entry (optional trace)
        try {
            PatientPortalMessage::create([
                'patient_id' => $patient->id,
                'doctor_id' => $schedule->doctor_id,
                'source' => 'medication_reminder',
                'title' => 'تذكير بموعد دواء: '.$schedule->medication_name,
                'message' => 'حان موعد تناول جرعة: '.$schedule->medication_name.' ('.$schedule->dosage.'). برجاء تأكيد تناول الجرعة من الملف الطبي.',
                'is_read' => false,
            ]);
        } catch (\Throwable $msgEx) {
            Log::channel('single')->debug('Portal message creation skipped: '.$msgEx->getMessage());
        }

        // Update status to sent and record channel
        $dose->update([
            'status' => DoseStatus::Sent,
            'notification_channel' => ! empty($channelsUsed) ? implode(',', $channelsUsed) : 'portal_only',
        ]);
    }
}
