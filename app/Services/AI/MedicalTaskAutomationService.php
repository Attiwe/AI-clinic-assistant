<?php

namespace App\Services\AI;

use App\Models\Patient;
use App\Models\PatientPortalMessage;

class MedicalTaskAutomationService
{
    /**
     * Automatically trigger portal messages or reminders based on patient status.
     */
    public function runAutomatedTriggers(Patient $patient): void
    {
        // Example 1: If patient hasn't visited in 30 days and has no upcoming appointments, send a friendly reminder via Portal Message
        $lastVisit = $patient->last_visit_date;
        $hasUpcoming = $patient->appointments()
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where('appointment_date', '>=', now())
            ->exists();

        if ($lastVisit && $lastVisit->diffInDays(now()) >= 30 && ! $hasUpcoming) {
            // Check if reminder was already sent in last 30 days
            $recentMessage = $patient->portalMessages()
                ->where('message', 'LIKE', '%متابعة روتينية%')
                ->where('created_at', '>=', now()->subDays(30))
                ->exists();

            if (! $recentMessage) {
                PatientPortalMessage::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $patient->doctor_id,
                    'sender_type' => 'doctor',
                    'message' => 'عزيزي المريض، لقد مر أكثر من شهر على زيارتك الأخيرة. نوصي بحجز موعد متابعة روتينية للاطمئنان على حالتك الصحية.',
                    'is_read' => false,
                ]);
            }
        }
    }
}
