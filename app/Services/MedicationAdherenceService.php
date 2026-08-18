<?php

namespace App\Services;

use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Support\Facades\Cache;

class MedicationAdherenceService
{
    /**
     * Calculate adherence percentage for a single medication schedule.
     */
    public function calculateForSchedule(MedicationSchedule $schedule): ?float
    {
        $doses = MedicationDoseLog::where('medication_schedule_id', $schedule->id)
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['taken', 'skipped', 'sent'])
            ->get();

        if ($doses->isEmpty()) {
            return null;
        }

        $taken = $doses->where('status', 'taken')->count();

        return round(($taken / $doses->count()) * 100, 1);
    }

    /**
     * Calculate adherence percentage across all schedules of a prescription.
     */
    public function calculateForPrescription(Prescription $prescription): ?float
    {
        $doses = MedicationDoseLog::whereHas('medicationSchedule', function ($query) use ($prescription) {
            $query->withoutGlobalScopes()->where('prescription_id', $prescription->id);
        })
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['taken', 'skipped', 'sent'])
            ->get();

        if ($doses->isEmpty()) {
            return null;
        }

        $taken = $doses->where('status', 'taken')->count();

        return round(($taken / $doses->count()) * 100, 1);
    }

    /**
     * Calculate overall adherence percentage for a patient.
     */
    public function calculateForPatient(Patient $patient, ?int $days = null): ?float
    {
        $query = MedicationDoseLog::whereHas('medicationSchedule', function ($q) use ($patient) {
            $q->withoutGlobalScopes()->where('patient_id', $patient->id);
        })
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['taken', 'skipped', 'sent']);

        if ($days) {
            $query->where('scheduled_at', '>=', now()->subDays($days));
        }

        $doses = $query->get();

        if ($doses->isEmpty()) {
            return null;
        }

        $taken = $doses->where('status', 'taken')->count();

        return round(($taken / $doses->count()) * 100, 1);
    }

    /**
     * Get a comprehensive adherence report for a patient (cacheable).
     *
     * @return array{
     *   overall_percentage: ?float,
     *   threshold: float,
     *   warning: bool,
     *   total_doses: int,
     *   taken_doses: int,
     *   skipped_doses: int,
     *   medications: array<int, array{
     *     id: int,
     *     name: string,
     *     dosage: ?string,
     *     frequency: string,
     *     percentage: ?float,
     *     total: int,
     *     taken: int,
     *     skipped: int,
     *     warning: bool
     *   }>
     * }
     */
    public function getSummaryForPatient(Patient $patient, ?int $days = null, bool $fresh = false): array
    {
        $cacheKey = "patient_adherence_{$patient->id}_".($days ?: 'all');

        if (! $fresh && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $threshold = (float) config('medication.adherence_warning_threshold', 80.0);

        $schedules = MedicationSchedule::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->with(['doseLogs' => function ($q) use ($days) {
                $q->where('scheduled_at', '<=', now())
                    ->whereIn('status', ['taken', 'skipped', 'sent']);
                if ($days) {
                    $q->where('scheduled_at', '>=', now()->subDays($days));
                }
            }])
            ->get();

        $allTotal = 0;
        $allTaken = 0;
        $allSkipped = 0;
        $medicationSummaries = [];

        foreach ($schedules as $schedule) {
            $doses = $schedule->doseLogs;
            $total = $doses->count();
            $taken = $doses->where('status', 'taken')->count();
            $skipped = $doses->where('status', 'skipped')->count();
            $percentage = $total > 0 ? round(($taken / $total) * 100, 1) : null;

            $allTotal += $total;
            $allTaken += $taken;
            $allSkipped += $skipped;

            $medicationSummaries[] = [
                'id' => $schedule->id,
                'name' => $schedule->medication_name,
                'dosage' => $schedule->dosage,
                'frequency' => is_object($schedule->frequency_type) ? $schedule->frequency_type->label() : (string) $schedule->frequency_type,
                'percentage' => $percentage,
                'total' => $total,
                'taken' => $taken,
                'skipped' => $skipped,
                'warning' => $percentage !== null && $percentage < $threshold,
            ];
        }

        $overallPercentage = $allTotal > 0 ? round(($allTaken / $allTotal) * 100, 1) : null;

        $summary = [
            'overall_percentage' => $overallPercentage,
            'threshold' => $threshold,
            'warning' => $overallPercentage !== null && $overallPercentage < $threshold,
            'total_doses' => $allTotal,
            'taken_doses' => $allTaken,
            'skipped_doses' => $allSkipped,
            'medications' => $medicationSummaries,
        ];

        Cache::put($cacheKey, $summary, 3600); // 1 hour

        return $summary;
    }
}
