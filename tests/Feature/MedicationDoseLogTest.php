<?php

use App\Enums\DoseFrequencyType;
use App\Enums\DoseStatus;
use App\Models\Doctor;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Services\DoseGeneratorService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->generator = app(DoseGeneratorService::class);
});

it('generates exactly one dose per scheduled time upon multiple scheduler executions (idempotent)', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'frequency_type' => DoseFrequencyType::Daily,
        'dose_times' => ['08:00', '20:00'],
        'starts_at' => today(),
        'ends_at' => today()->addDays(5),
        'is_active' => true,
        'auto_remind' => true,
    ]);

    // First run
    $firstRunCount = $this->generator->generateUpcomingDoses(24);
    expect($firstRunCount)->toBeGreaterThan(0);

    $initialDoseCount = MedicationDoseLog::where('medication_schedule_id', $schedule->id)->count();

    // Second run immediately afterwards
    $secondRunCount = $this->generator->generateUpcomingDoses(24);
    expect($secondRunCount)->toBe(0);

    $subsequentDoseCount = MedicationDoseLog::where('medication_schedule_id', $schedule->id)->count();
    expect($subsequentDoseCount)->toBe($initialDoseCount);
});

it('does not generate doses after ends_at date', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'frequency_type' => DoseFrequencyType::Daily,
        'dose_times' => ['09:00', '21:00'],
        'starts_at' => today()->subDays(5),
        'ends_at' => today()->subDay(), // Ended yesterday
        'is_active' => true,
        'auto_remind' => true,
    ]);

    $created = $this->generator->generateForSchedule($schedule, 48);
    expect($created)->toBe(0);
});

it('does not generate automated doses for as_needed frequency with auto_remind disabled', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'frequency_type' => DoseFrequencyType::AsNeeded,
        'auto_remind' => false,
        'is_active' => true,
    ]);

    $created = $this->generator->generateForSchedule($schedule, 48);
    expect($created)->toBe(0);
});

it('correctly respects schedule timezone and converts to UTC in scheduled_at', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'frequency_type' => DoseFrequencyType::Daily,
        'dose_times' => ['14:00'],
        'timezone' => 'Asia/Dubai', // UTC+4
        'starts_at' => today(),
        'ends_at' => today()->addDays(2),
        'is_active' => true,
        'auto_remind' => true,
    ]);

    $this->generator->generateForSchedule($schedule, 24);

    $dose = MedicationDoseLog::where('medication_schedule_id', $schedule->id)->first();
    expect($dose)->not->toBeNull();

    // 14:00 in Dubai (UTC+4) is 10:00 UTC
    $utcMoment = Carbon::parse($dose->getRawOriginal('scheduled_at'), 'UTC');
    expect($utcMoment->hour)->toBe(10);
    expect($utcMoment->timezone('Asia/Dubai')->hour)->toBe(14);
});

it('handles dose status transitions correctly: taken, snoozed, and skipped', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'unique_test_dose_1',
    ]);

    // Snooze
    $dose->snooze(15);
    $dose->refresh();
    expect($dose->status)->toBe(DoseStatus::Snoozed);
    expect($dose->snooze_until)->not->toBeNull();
    expect($dose->actioned_at)->not->toBeNull();

    // Mark as Taken
    $dose->markAsTaken();
    $dose->refresh();
    expect($dose->status)->toBe(DoseStatus::Taken);
    expect($dose->snooze_until)->toBeNull();

    // Create another dose and skip
    $dose2 = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'unique_test_dose_2',
    ]);

    $dose2->skip('أعراض جانبية بسيطة');
    $dose2->refresh();
    expect($dose2->status)->toBe(DoseStatus::Skipped);
    expect($dose2->skip_reason)->toBe('أعراض جانبية بسيطة');
});
