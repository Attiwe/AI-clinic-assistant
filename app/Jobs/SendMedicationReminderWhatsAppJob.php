<?php

namespace App\Jobs;

use App\Models\MedicationDoseLog;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMedicationReminderWhatsAppJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public MedicationDoseLog $doseLog
    ) {}

    public function handle(WhatsAppQuotaService $quotaService): void
    {
        // 1. Check feature flag
        if (! config('medication.whatsapp_reminders_enabled', false)) {
            return;
        }

        $schedule = $this->doseLog->medicationSchedule;
        if (! $schedule) {
            return;
        }

        $patient = $schedule->patient;
        $doctor = $schedule->doctor;

        if (! $patient || ! $doctor || empty($patient->phone)) {
            return;
        }

        // 2. Check patient preference
        $pref = $patient->notificationPreference;
        if (! $pref || ! $pref->whatsapp_reminders_enabled) {
            return;
        }

        // 3. Check doctor subscription & active status
        if (! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            return;
        }

        // 4. Check monthly WhatsApp quota
        if (! $quotaService->canSendMessage($doctor)) {
            Log::channel('whatsapp')->warning("Medication WhatsApp reminder for dose {$this->doseLog->id} skipped — doctor {$doctor->id} WhatsApp quota exhausted.");

            return;
        }

        try {
            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            $portalUrl = $patient->portal_token
                ? route('patient-portal.show', $patient->portal_token)
                : '';

            $message = "مرحباً {$patient->name} 👋\n\nتذكير بموعد دواء: *{$schedule->medication_name}*\n";
            if ($schedule->dosage) {
                $message .= "الجرعة: {$schedule->dosage}\n";
            }
            if ($schedule->instructions) {
                $message .= "التعليمات: {$schedule->instructions}\n";
            }
            if ($portalUrl) {
                $message .= "\nلتأكيد أو تأجيل الجرعة من ملفك الطبي:\n{$portalUrl}";
            }

            $waService->sendText($patient->phone, $message);

            // Record quota usage
            $quotaService->recordMessageSent($doctor);
        } catch (\Throwable $e) {
            Log::channel('whatsapp')->error("Failed to send medication WhatsApp reminder for dose {$this->doseLog->id}: ".$e->getMessage());
        }
    }
}
