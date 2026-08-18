<?php

use App\Enums\DoseStatus;
use App\Models\Doctor;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Services\PatientPortalTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->tokenService = new PatientPortalTokenService;
    $this->token = $this->tokenService->generateToken($this->patient);
});

it('returns medication data in JSON for valid portal token', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'بنادول إكسترا',
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now()->addHour(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'key_portal_1',
    ]);

    $response = $this->getJson(route('patient-portal.medications.index', $this->token));

    $response->assertSuccessful();
    $response->assertJsonStructure([
        'schedules',
        'doses',
        'preferences',
        'has_push_subscription',
        'adherence',
    ]);
    $response->assertJsonFragment(['medication_name' => 'بنادول إكسترا']);
});

it('returns 404 for invalid or expired portal token on medication routes', function () {
    $response = $this->getJson(route('patient-portal.medications.index', 'invalid_random_token_string_here_123456789'));
    $response->assertNotFound();
});

it('allows patient to confirm taking a dose via portal API', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'key_portal_2',
    ]);

    $response = $this->postJson(route('patient-portal.medications.dose.confirm', $this->token), [
        'dose_id' => $dose->id,
    ]);

    $response->assertSuccessful();
    $response->assertJson(['success' => true]);

    $dose->refresh();
    expect($dose->status)->toBe(DoseStatus::Taken);
});

it('prevents Patient A from modifying Patient B doses (cross-tenant isolation)', function () {
    $patientB = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $scheduleB = MedicationSchedule::factory()->create([
        'patient_id' => $patientB->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $doseB = MedicationDoseLog::create([
        'medication_schedule_id' => $scheduleB->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'key_portal_b',
    ]);

    // Patient A tries to confirm Patient B's dose
    $response = $this->postJson(route('patient-portal.medications.dose.confirm', $this->token), [
        'dose_id' => $doseB->id,
    ]);

    $response->assertForbidden();
    $doseB->refresh();
    expect($doseB->status)->toBe(DoseStatus::Pending);
});

it('allows patient to snooze a dose via portal API', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'key_portal_snooze',
    ]);

    $response = $this->postJson(route('patient-portal.medications.dose.snooze', $this->token), [
        'dose_id' => $dose->id,
        'minutes' => 15,
    ]);

    $response->assertSuccessful();
    $dose->refresh();
    expect($dose->status)->toBe(DoseStatus::Snoozed);
    expect($dose->snooze_until)->not->toBeNull();
});

it('allows patient to skip a dose with optional reason via portal API', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'key_portal_skip',
    ]);

    $response = $this->postJson(route('patient-portal.medications.dose.skip', $this->token), [
        'dose_id' => $dose->id,
        'reason' => 'غير متوفر بالمنزل',
    ]);

    $response->assertSuccessful();
    $dose->refresh();
    expect($dose->status)->toBe(DoseStatus::Skipped);
    expect($dose->skip_reason)->toBe('غير متوفر بالمنزل');
});

it('allows patient to register and unregister push subscriptions', function () {
    $endpoint = 'https://updates.push.services.mozilla.com/wpush/v2/test_endpoint_123';

    // Register
    $response = $this->postJson(route('patient-portal.push.subscribe', $this->token), [
        'endpoint' => $endpoint,
        'public_key' => 'test_public_key_abc',
        'auth_token' => 'test_auth_token_xyz',
    ]);

    $response->assertSuccessful();
    $this->assertDatabaseHas('patient_push_subscriptions', [
        'patient_id' => $this->patient->id,
        'endpoint' => $endpoint,
    ]);

    // Unsubscribe
    $unsubResponse = $this->postJson(route('patient-portal.push.unsubscribe', $this->token), [
        'endpoint' => $endpoint,
    ]);

    $unsubResponse->assertSuccessful();
    $this->assertDatabaseMissing('patient_push_subscriptions', [
        'endpoint' => $endpoint,
    ]);
});
