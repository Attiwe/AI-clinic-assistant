<?php

namespace App\Services\Predictive;

use App\Models\Patient;
use Illuminate\Support\Collection;

class PatientDataAggregator
{
    /**
     * Gather all clinical, laboratory, pharmacological, and historical data for a patient.
     *
     * @return array<string, mixed>
     */
    public function aggregate(Patient $patient): array
    {
        // Eager load all related medical modalities if not loaded
        $patient->loadMissing([
            'medicalInfo',
            'conditions',
            'appointments' => fn ($q) => $q->orderBy('appointment_date', 'asc'),
            'prescriptions' => fn ($q) => $q->orderBy('prescription_date', 'asc'),
            'radiologies' => fn ($q) => $q->with('files')->orderBy('radiology_date', 'asc'),
            'medicalRequests' => fn ($q) => $q->orderBy('created_at', 'asc'),
            'nutritionSessions' => fn ($q) => $q->orderBy('session_date', 'asc'),
        ]);

        return [
            'patient_id' => $patient->id,
            'demographics' => $this->extractDemographics($patient),
            'medical_history' => $this->extractMedicalHistory($patient),
            'vitals_history' => $this->extractVitalsHistory($patient),
            'lab_results' => $this->extractLabResults($patient),
            'imaging_reports' => $this->extractImagingReports($patient),
            'medication_history' => $this->extractMedicationHistory($patient),
            'clinical_visits' => $this->extractVisits($patient),
            'nutrition_records' => $this->extractNutritionRecords($patient),
            'has_sufficient_longitudinal_data' => $this->checkDataSufficiency($patient),
        ];
    }

    protected function extractDemographics(Patient $patient): array
    {
        $age = $patient->computed_age ?? $patient->age;
        $gender = $patient->gender ?? 'unspecified';

        // Calculate latest weight and BMI
        $latestNutrition = $patient->nutritionSessions->last();
        $weight = $latestNutrition?->weight;
        $height = $latestNutrition?->height;
        $bmi = $latestNutrition?->bmi;

        // Fallback to appointment extra_data or medical info if available
        if (! $bmi && $weight && $height && $height > 0) {
            $heightM = $height > 3 ? $height / 100 : $height; // convert cm to meters
            $bmi = round($weight / ($heightM * $heightM), 1);
        }

        return [
            'age' => $age,
            'gender' => $gender,
            'weight' => $weight,
            'height' => $height,
            'bmi' => $bmi,
            'name' => $patient->name,
            'phone' => $patient->phone,
        ];
    }

    protected function extractMedicalHistory(Patient $patient): array
    {
        $info = $patient->medicalInfo;

        return [
            'chronic_diseases' => $patient->all_chronic_diseases ?? [],
            'allergies' => $patient->all_allergies ?? [],
            'previous_surgeries' => $info?->previous_surgeries ?? [],
            'family_medical_history' => $info?->family_medical_history,
            'smoking_status' => $info?->smoking_status,
            'exercise_frequency' => $info?->exercise_frequency,
            'alcohol_use' => (bool) $info?->alcohol_use,
        ];
    }

    protected function extractVitalsHistory(Patient $patient): Collection
    {
        $records = collect();

        foreach ($patient->appointments as $apt) {
            $vitals = $apt->extra_data['vitals'] ?? null;
            $bp = $apt->extra_data['bp'] ?? ($vitals['bp'] ?? null);
            $pulse = $apt->extra_data['pulse'] ?? ($vitals['pulse'] ?? null);
            $sugar = $apt->extra_data['sugar'] ?? ($vitals['sugar'] ?? null);
            $temp = $apt->extra_data['temp'] ?? ($vitals['temp'] ?? null);
            $spo2 = $apt->extra_data['spo2'] ?? ($vitals['spo2'] ?? null);

            // Also inspect notes or doctor_notes for vital sign mentions (e.g. BP 130/85)
            if (! $bp && ! empty($apt->doctor_notes)) {
                if (preg_match('/(?:BP|ضغط(?:\s+الدم)?)\s*[:=]?\s*(\d{2,3}\s*[\/\\]\s*\d{2,3})/i', $apt->doctor_notes, $matches)) {
                    $bp = str_replace(' ', '', $matches[1]);
                }
            }

            if ($bp || $pulse || $sugar || $temp || $spo2) {
                $records->push([
                    'source_type' => 'appointment',
                    'source_id' => $apt->id,
                    'date' => $apt->appointment_date?->format('Y-m-d') ?? $apt->created_at->format('Y-m-d'),
                    'bp' => $bp,
                    'pulse' => $pulse,
                    'sugar' => $sugar,
                    'temp' => $temp,
                    'spo2' => $spo2,
                ]);
            }
        }

        return $records->sortBy('date')->values();
    }

    protected function extractLabResults(Patient $patient): Collection
    {
        $labs = collect();

        // 1. From Radiology items of type 'lab_test' or with lab titles
        foreach ($patient->radiologies as $rad) {
            $isLab = $rad->type?->value === 'lab_test'
                || preg_match('/(?:تحليل|فحص|دم|سكر|وظائف|كلى|كبد|hba1c|glucose|cbc|creatinine|egfr|alt|ast|lipid)/i', (string) $rad->title);

            if ($isLab) {
                $labs->push([
                    'source_type' => 'radiology',
                    'source_id' => $rad->id,
                    'title' => $rad->title,
                    'date' => $rad->radiology_date?->format('Y-m-d') ?? $rad->created_at->format('Y-m-d'),
                    'result' => $rad->result ?? ($rad->doctor_note ?? $rad->notes),
                    'status' => $rad->status?->value ?? 'completed',
                    'raw_item' => $rad,
                ]);
            }
        }

        // 2. From Medical Requests
        foreach ($patient->medicalRequests as $mr) {
            if ($mr->request_type === 'lab_test' || preg_match('/(?:تحليل|lab)/i', (string) $mr->title)) {
                $labs->push([
                    'source_type' => 'medical_request',
                    'source_id' => $mr->id,
                    'title' => $mr->title,
                    'date' => $mr->completed_at?->format('Y-m-d') ?? $mr->created_at->format('Y-m-d'),
                    'result' => $mr->result_summary ?? $mr->clinical_info,
                    'status' => $mr->status?->value ?? 'completed',
                    'raw_item' => $mr,
                ]);
            }
        }

        return $labs->sortBy('date')->values();
    }

    protected function extractImagingReports(Patient $patient): Collection
    {
        return $patient->radiologies
            ->filter(fn ($r) => $r->type?->value !== 'lab_test')
            ->map(fn ($r) => [
                'source_type' => 'radiology',
                'source_id' => $r->id,
                'type' => $r->type?->label() ?? 'أشعة',
                'title' => $r->title,
                'body_part' => $r->body_part,
                'date' => $r->radiology_date?->format('Y-m-d') ?? $r->created_at->format('Y-m-d'),
                'result' => $r->result,
                'notes' => $r->doctor_note ?? $r->notes,
            ])
            ->values();
    }

    protected function extractMedicationHistory(Patient $patient): Collection
    {
        $all = collect();

        // 1. Formal prescriptions
        foreach ($patient->prescriptions as $rx) {
            $all->push([
                'source_type' => 'prescription',
                'source_id' => $rx->id,
                'name' => $rx->medication_name,
                'dosage' => $rx->dosage,
                'frequency' => $rx->frequency,
                'duration' => $rx->duration,
                'instructions' => $rx->instructions,
                'date' => $rx->prescription_date?->format('Y-m-d') ?? $rx->created_at->format('Y-m-d'),
            ]);
        }

        // 2. Current medications list from medical info
        $currentMeds = $patient->medicalInfo?->current_medications ?? [];
        foreach ($currentMeds as $med) {
            $medName = is_array($med) ? ($med['name'] ?? '') : (string) $med;
            if (! empty(trim($medName))) {
                $all->push([
                    'source_type' => 'medical_info',
                    'source_id' => $patient->medicalInfo?->id,
                    'name' => $medName,
                    'dosage' => is_array($med) ? ($med['dosage'] ?? null) : null,
                    'frequency' => is_array($med) ? ($med['frequency'] ?? null) : null,
                    'duration' => null,
                    'instructions' => null,
                    'date' => $patient->medicalInfo?->updated_at?->format('Y-m-d') ?? now()->format('Y-m-d'),
                ]);
            }
        }

        return $all->sortBy('date')->values();
    }

    protected function extractVisits(Patient $patient): Collection
    {
        return $patient->appointments
            ->map(fn ($apt) => [
                'source_type' => 'appointment',
                'source_id' => $apt->id,
                'date' => $apt->appointment_date?->format('Y-m-d') ?? $apt->created_at->format('Y-m-d'),
                'type' => $apt->type,
                'status' => $apt->status,
                'chief_complaint' => $apt->chief_complaint,
                'diagnosis' => $apt->diagnosis,
                'doctor_notes' => $apt->doctor_notes,
                'notes' => $apt->notes,
            ])
            ->values();
    }

    protected function extractNutritionRecords(Patient $patient): Collection
    {
        return $patient->nutritionSessions
            ->map(fn ($s) => [
                'source_type' => 'nutrition_session',
                'source_id' => $s->id,
                'date' => $s->session_date?->format('Y-m-d') ?? $s->created_at->format('Y-m-d'),
                'weight' => $s->weight,
                'height' => $s->height,
                'bmi' => $s->bmi,
                'body_fat' => $s->body_fat_percentage,
                'notes' => $s->progress_notes,
            ])
            ->values();
    }

    protected function checkDataSufficiency(Patient $patient): bool
    {
        $hasMeds = $patient->prescriptions->isNotEmpty() || ! empty($patient->medicalInfo?->current_medications);
        $hasVisits = $patient->appointments->isNotEmpty();
        $hasLabs = $patient->radiologies->isNotEmpty() || $patient->medicalRequests->isNotEmpty();
        $hasHistory = ! empty($patient->all_chronic_diseases) || ! empty($patient->all_allergies);

        // Meaningful predictive analysis requires at least 2 distinct clinical dimensions
        $dimensionsCount = ($hasMeds ? 1 : 0) + ($hasVisits ? 1 : 0) + ($hasLabs ? 1 : 0) + ($hasHistory ? 1 : 0);

        return $dimensionsCount >= 2;
    }
}
