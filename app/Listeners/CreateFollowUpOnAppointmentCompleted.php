<?php

namespace App\Listeners;

use App\Events\AppointmentCompleted;
use App\Jobs\SendPostVisitFollowUpJob;
use App\Models\FollowUp;
use App\Services\PatientPortalTokenService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class CreateFollowUpOnAppointmentCompleted implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AppointmentCompleted $event): void
    {
        $appointment = $event->appointment;

        if ($appointment->type === 'emergency') {
            $scheduledAt = now()->addDays(3);
        } elseif ($appointment->type === 'follow_up') {
            $scheduledAt = now()->addDays(14);
        } else {
            $scheduledAt = now()->addDays(7);
        }

        $followUp = FollowUp::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'type' => 'post_visit_checkin',
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
            'risk_level' => 'normal',
            'portal_chat_enabled' => true,
        ]);

        // Ensure the patient has a portal token
        $patient = $appointment->patient;
        if ($patient && ! $patient->portal_token) {
            try {
                app(PatientPortalTokenService::class)->ensureToken($patient);
            } catch (\Exception $e) {
                Log::warning("Failed to generate portal token for patient {$patient->id}: {$e->getMessage()}");
            }
        }

        // Dispatch post-visit AI follow-up job (delayed until scheduled time)
        SendPostVisitFollowUpJob::dispatch($followUp)->delay($scheduledAt);

        Log::info("Follow-up (post_visit_checkin) scheduled for patient {$appointment->patient_id} on {$scheduledAt}");
    }
}
