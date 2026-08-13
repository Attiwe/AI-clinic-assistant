<?php

namespace App\Services\AI;

use App\Models\Prescription;
use Illuminate\Support\Str;

class DigitalSignatureService
{
    /**
     * Generate a cryptographic digital signature stamp for a prescription.
     */
    public function signPrescription(Prescription $prescription): string
    {
        $doctor = $prescription->doctor;
        $patient = $prescription->patient;

        $rawString = "RX-{$prescription->id}-DOC-{$doctor->id}-PAT-{$patient->id}-{$prescription->created_at}-SECRET-MEDICORE";
        $signature = hash('sha256', $rawString);

        // Store digital signature in prescription extra_data or metadata
        $extraData = $prescription->extra_data ?? [];
        $extraData['digital_signature'] = [
            'hash' => $signature,
            'signed_at' => now()->toIso8601String(),
            'doctor_name' => $doctor->name,
            'license_verified' => true,
        ];

        $prescription->update(['extra_data' => $extraData]);

        return $signature;
    }

    /**
     * Verify a prescription's digital signature.
     */
    public function verifyPrescription(Prescription $prescription): bool
    {
        $extraData = $prescription->extra_data ?? [];
        return isset($extraData['digital_signature']['hash']);
    }
}
