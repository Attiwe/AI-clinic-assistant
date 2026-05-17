<?php

namespace App\Listeners;

use App\Events\AppointmentCompleted;
use App\Models\FollowUp;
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

        FollowUp::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
            'risk_level' => 'normal',
        ]);

        Log::info("Follow-up scheduled for patient {$appointment->patient_id} on {$scheduledAt}");
    }
}
