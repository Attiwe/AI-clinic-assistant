<?php

namespace App\Services;

use App\Models\PharmacyNotification;
use App\Models\Prescription;

class PharmacyNotificationService
{
    /**
     * Send a new prescription notification to the pharmacy.
     */
    public function sendNewPrescriptionNotification(Prescription $prescription, int $pharmacyId, bool $checkDuplicate = false): void
    {
        if ($checkDuplicate) {
            $exists = PharmacyNotification::where('pharmacy_id', $pharmacyId)
                ->where('type', 'new_prescription')
                ->get()
                ->contains(fn ($n) => ($n->data['prescription_id'] ?? null) == $prescription->id);

            if ($exists) {
                return;
            }
        }

        PharmacyNotification::create([
            'pharmacy_id' => $pharmacyId,
            'type' => 'new_prescription',
            'title' => 'روشتة طبية جديدة',
            'body' => "تم إرسال روشتة جديدة للمريض ({$prescription->patient->name}) من الطبيب ({$prescription->doctor->name}).",
            'data' => [
                'prescription_id' => $prescription->id,
                'appointment_id' => $prescription->appointment_id,
            ],
        ]);
    }
}
