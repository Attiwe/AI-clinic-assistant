<?php

namespace App\Listeners;

use App\Events\PatientFlagged;
use App\Models\DoctorNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyDoctorOfFlaggedPatient implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(PatientFlagged $event): void
    {
        $patient = $event->patient;
        $doctor = $patient->doctor;

        $doctor->notify(new \App\Notifications\DoctorAlertNotification(
            'مريض يحتاج متابعة حذرة',
            "تم وضع علامة على المريض {$patient->name}. السبب: {$patient->flag_reason}",
            'high',
            ['patient_id' => $patient->id]
        ));
    }
}
