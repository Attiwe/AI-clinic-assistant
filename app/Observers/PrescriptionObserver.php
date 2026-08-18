<?php

namespace App\Observers;

use App\Models\Prescription;
use App\Services\MedicationScheduleService;

class PrescriptionObserver
{
    /**
     * Handle the Prescription "deleting" event.
     */
    public function deleting(Prescription $prescription): void
    {
        app(MedicationScheduleService::class)->deactivateForPrescription($prescription);
    }

    /**
     * Handle the Prescription "deleted" event.
     */
    public function deleted(Prescription $prescription): void
    {
        app(MedicationScheduleService::class)->deactivateForPrescription($prescription);
    }
}
