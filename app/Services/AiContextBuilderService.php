<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Patient;

class AiContextBuilderService
{
    /**
     * Build comprehensive patient context string for the portal AI chat system prompt.
     */
    public function buildPortalContext(Patient $patient): string
    {
        $patient->load([
            'medicalInfo',
            'conditions',
            'prescriptions',
            'radiologies',
            'appointments' => fn ($q) => $q->withoutGlobalScopes()->where('patient_id', $patient->id)
                ->where('doctor_id', $patient->doctor_id)
                ->latest('appointment_date')->take(10),
        ]);

        $medicalInfo = $patient->medicalInfo;
        $lines = [];

        $lines[] = '=== بيانات المريض ===';
        $lines[] = "الاسم: {$patient->name}";
        $lines[] = 'العمر: '.($patient->computed_age ?? 'غير محدد');
        $lines[] = 'الجنس: '.($patient->gender ?? 'غير محدد');
        $lines[] = 'فصيلة الدم: '.($patient->blood_type ?? 'غير محدد');

        // Chronic diseases
        $chronicDiseases = $patient->all_chronic_diseases;
        if (! empty($chronicDiseases)) {
            $lines[] = "\n=== الأمراض المزمنة ===";
            $lines[] = implode('، ', $chronicDiseases);
        }

        // Allergies
        $allergies = $patient->all_allergies;
        if (! empty($allergies)) {
            $lines[] = "\n=== الحساسيات ===";
            $lines[] = implode('، ', $allergies);
        }

        // Current medications
        if (! empty($medicalInfo?->current_medications)) {
            $lines[] = "\n=== الأدوية الحالية ===";
            $lines[] = implode('، ', $medicalInfo->current_medications);
        }

        // Previous surgeries
        if (! empty($medicalInfo?->previous_surgeries)) {
            $lines[] = "\n=== العمليات السابقة ===";
            $lines[] = implode('، ', $medicalInfo->previous_surgeries);
        }

        // Recent appointments
        $appointments = $patient->appointments->take(5);
        if ($appointments->isNotEmpty()) {
            $lines[] = "\n=== آخر المواعيد ===";
            foreach ($appointments as $apt) {
                $date = $apt->appointment_date?->format('Y-m-d') ?? '';
                $diagnosis = $apt->diagnosis ?? 'لا يوجد تشخيص';
                $notes = $apt->doctor_notes ?? '';
                $typeLabel = $apt->type_label ?? $apt->type;
                $lines[] = "- {$date} ({$typeLabel}): {$diagnosis}".($notes ? " | ملاحظات: {$notes}" : '');
            }
        }

        // Recent prescriptions
        $prescriptions = $patient->prescriptions->take(15);
        if ($prescriptions->isNotEmpty()) {
            $lines[] = "\n=== الروشتات الأخيرة ===";
            foreach ($prescriptions as $rx) {
                $lines[] = "- {$rx->medication_name} | جرعة: {$rx->dosage} | {$rx->frequency}".
                    ($rx->duration ? " | مدة: {$rx->duration}" : '').
                    ($rx->instructions ? " | تعليمات: {$rx->instructions}" : '');
            }
        }

        // Recent radiologies
        $radiologies = $patient->radiologies->take(5);
        if ($radiologies->isNotEmpty()) {
            $lines[] = "\n=== الأشعة والتحاليل ===";
            foreach ($radiologies as $rad) {
                $lines[] = "- {$rad->type_label}: {$rad->title}".
                    ($rad->result ? " | النتيجة: {$rad->result}" : '').
                    " ({$rad->radiology_date?->format('Y-m-d')})";
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Build context for the post-visit automated follow-up message.
     *
     * @return array{patient_name: string, date: string, visit_note: string, prescription: string, visit_type: string}
     */
    public function buildPostVisitContext(Appointment $appointment): array
    {
        $appointment->load(['patient', 'prescriptions']);

        $prescriptionText = '';
        if ($appointment->prescriptions->isNotEmpty()) {
            $meds = $appointment->prescriptions->map(function ($rx) {
                return "{$rx->medication_name} ({$rx->dosage} - {$rx->frequency})";
            });
            $prescriptionText = $meds->implode('، ');
        }

        return [
            'patient_name' => $appointment->patient->name ?? 'المريض',
            'date' => $appointment->appointment_date?->format('Y-m-d') ?? now()->format('Y-m-d'),
            'visit_note' => $appointment->diagnosis ?? $appointment->doctor_notes ?? 'كشف عام',
            'prescription' => $prescriptionText ?: 'لم يتم وصف أدوية',
            'visit_type' => $appointment->type_label ?? 'كشف',
        ];
    }
}
