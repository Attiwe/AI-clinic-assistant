<?php

namespace App\Services;

use App\Enums\DoseFrequencyType;
use App\Models\Doctor;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MedicationScheduleService
{
    public function __construct(
        protected DoseGeneratorService $doseGenerator
    ) {}

    /**
     * Create a new medication schedule and immediately generate upcoming doses.
     *
     * @param  array<string, mixed>  $data
     */
    public function createSchedule(Patient $patient, Doctor $doctor, array $data, ?Prescription $prescription = null): MedicationSchedule
    {
        $this->validateScheduleRules($data);

        return DB::transaction(function () use ($patient, $doctor, $data, $prescription) {
            $schedule = MedicationSchedule::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $data['branch_id'] ?? current_branch_id(),
                'prescription_id' => $prescription?->id ?? ($data['prescription_id'] ?? null),
                'medication_name' => $data['medication_name'],
                'dosage' => $data['dosage'] ?? null,
                'instructions' => $data['instructions'] ?? null,
                'frequency_type' => $data['frequency_type'],
                'dose_times' => $data['dose_times'] ?? [],
                'specific_days' => $data['specific_days'] ?? [],
                'interval_hours' => $data['interval_hours'] ?? null,
                'timezone' => $data['timezone'] ?? 'Africa/Cairo',
                'starts_at' => $data['starts_at'] ?? today()->toDateString(),
                'ends_at' => $data['ends_at'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'auto_remind' => $data['auto_remind'] ?? ($data['frequency_type'] !== DoseFrequencyType::AsNeeded->value && $data['frequency_type'] !== DoseFrequencyType::AsNeeded),
            ]);

            // Generate initial batch of doses if schedule is active
            if ($schedule->is_active && $schedule->auto_remind) {
                $this->doseGenerator->generateForSchedule($schedule);
            }

            return $schedule;
        });
    }

    /**
     * Update an existing medication schedule.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSchedule(MedicationSchedule $schedule, array $data): MedicationSchedule
    {
        $this->validateScheduleRules($data);

        return DB::transaction(function () use ($schedule, $data) {
            $schedule->update([
                'medication_name' => $data['medication_name'] ?? $schedule->medication_name,
                'dosage' => array_key_exists('dosage', $data) ? $data['dosage'] : $schedule->dosage,
                'instructions' => array_key_exists('instructions', $data) ? $data['instructions'] : $schedule->instructions,
                'frequency_type' => $data['frequency_type'] ?? $schedule->frequency_type,
                'dose_times' => array_key_exists('dose_times', $data) ? $data['dose_times'] : $schedule->dose_times,
                'specific_days' => array_key_exists('specific_days', $data) ? $data['specific_days'] : $schedule->specific_days,
                'interval_hours' => array_key_exists('interval_hours', $data) ? $data['interval_hours'] : $schedule->interval_hours,
                'timezone' => $data['timezone'] ?? $schedule->timezone,
                'starts_at' => $data['starts_at'] ?? $schedule->starts_at,
                'ends_at' => array_key_exists('ends_at', $data) ? $data['ends_at'] : $schedule->ends_at,
                'is_active' => $data['is_active'] ?? $schedule->is_active,
                'auto_remind' => $data['auto_remind'] ?? $schedule->auto_remind,
            ]);

            // If deactivated, delete future pending doses
            if (! $schedule->is_active || ! $schedule->auto_remind) {
                $schedule->doseLogs()
                    ->where('status', 'pending')
                    ->where('scheduled_at', '>', now())
                    ->delete();
            } else {
                // Regenerate upcoming doses with updated parameters
                $this->doseGenerator->generateForSchedule($schedule);
            }

            return $schedule;
        });
    }

    /**
     * Deactivate a schedule and clear upcoming pending doses.
     */
    public function deactivateSchedule(MedicationSchedule $schedule): void
    {
        DB::transaction(function () use ($schedule) {
            $schedule->update(['is_active' => false]);
            $schedule->doseLogs()
                ->where('status', 'pending')
                ->where('scheduled_at', '>', now())
                ->delete();
        });
    }

    /**
     * Deactivate all schedules associated with a prescription (e.g. on prescription deletion or completion).
     */
    public function deactivateForPrescription(Prescription $prescription): void
    {
        $schedules = MedicationSchedule::withoutGlobalScopes()
            ->where('prescription_id', $prescription->id)
            ->get();

        foreach ($schedules as $schedule) {
            $this->deactivateSchedule($schedule);
        }
    }

    /**
     * Validate rules specific to the frequency type.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    protected function validateScheduleRules(array $data): void
    {
        $freq = $data['frequency_type'] ?? null;
        if ($freq instanceof DoseFrequencyType) {
            $freq = $freq->value;
        }

        if ($freq === DoseFrequencyType::Daily->value || $freq === DoseFrequencyType::SpecificDays->value) {
            if (empty($data['dose_times']) || ! is_array($data['dose_times'])) {
                throw ValidationException::withMessages([
                    'dose_times' => ['يجب تحديد وقت واحد على الأقل للجرعة اليومية.'],
                ]);
            }
        }

        if ($freq === DoseFrequencyType::SpecificDays->value) {
            if (empty($data['specific_days']) || ! is_array($data['specific_days'])) {
                throw ValidationException::withMessages([
                    'specific_days' => ['يجب تحديد الأيام المحددة في الأسبوع.'],
                ]);
            }
        }

        if ($freq === DoseFrequencyType::EveryNHours->value) {
            $interval = (int) ($data['interval_hours'] ?? 0);
            if ($interval < 1 || $interval > 24) {
                throw ValidationException::withMessages([
                    'interval_hours' => ['يجب تحديد فاصل زمني صحيح بين 1 و 24 ساعة.'],
                ]);
            }
        }
    }
}
