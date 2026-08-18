<?php

use App\Enums\DoseStatus;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\MedicationAdherenceService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->adherenceService = app(MedicationAdherenceService::class);
});

it('calculates adherence percentage accurately per schedule (3 taken + 1 skipped = 75%)', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    // 3 taken doses in the past
    for ($i = 1; $i <= 3; $i++) {
        MedicationDoseLog::create([
            'medication_schedule_id' => $schedule->id,
            'scheduled_at' => now()->subDays($i),
            'status' => DoseStatus::Taken,
            'unique_key' => "taken_key_{$i}",
        ]);
    }

    // 1 skipped dose
    MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now()->subHours(5),
        'status' => DoseStatus::Skipped,
        'unique_key' => 'skipped_key_1',
    ]);

    $percentage = $this->adherenceService->calculateForSchedule($schedule);
    expect($percentage)->toBe(75.0);

    // Check summary and warning badge (threshold is 80)
    $summary = $this->adherenceService->getSummaryForPatient($this->patient);
    expect($summary['overall_percentage'])->toBe(75.0);
    expect($summary['warning'])->toBeTrue();
    expect($summary['taken_doses'])->toBe(3);
    expect($summary['skipped_doses'])->toBe(1);
});

it('shows no warning when adherence is at or above threshold (80%+)', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    // 4 taken + 1 skipped = 80%
    for ($i = 1; $i <= 4; $i++) {
        MedicationDoseLog::create([
            'medication_schedule_id' => $schedule->id,
            'scheduled_at' => now()->subDays($i),
            'status' => DoseStatus::Taken,
            'unique_key' => "taken_80_{$i}",
        ]);
    }

    MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now()->subHours(2),
        'status' => DoseStatus::Skipped,
        'unique_key' => 'skipped_80_1',
    ]);

    $summary = $this->adherenceService->getSummaryForPatient($this->patient);
    expect($summary['overall_percentage'])->toBe(80.0);
    expect($summary['warning'])->toBeFalse();
});

it('calculates adherence percentage across all schedules linked to a prescription', function () {
    $appointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $prescription = Prescription::create([
        'appointment_id' => $appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'روشتة مجمعة',
        'prescription_date' => today(),
    ]);

    $schedule1 = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_id' => $prescription->id,
    ]);

    $schedule2 = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_id' => $prescription->id,
    ]);

    MedicationDoseLog::create([
        'medication_schedule_id' => $schedule1->id,
        'scheduled_at' => now()->subDay(),
        'status' => DoseStatus::Taken,
        'unique_key' => 'rx_taken_1',
    ]);

    MedicationDoseLog::create([
        'medication_schedule_id' => $schedule2->id,
        'scheduled_at' => now()->subDay(),
        'status' => DoseStatus::Taken,
        'unique_key' => 'rx_taken_2',
    ]);

    $rxPercentage = $this->adherenceService->calculateForPrescription($prescription);
    expect($rxPercentage)->toBe(100.0);
});

it('returns null adherence percentage when patient has zero recorded past doses', function () {
    $summary = $this->adherenceService->getSummaryForPatient($this->patient);
    expect($summary['overall_percentage'])->toBeNull();
    expect($summary['warning'])->toBeFalse();
    expect($summary['total_doses'])->toBe(0);
});
