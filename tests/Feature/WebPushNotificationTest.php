<?php

use App\Jobs\SendMedicationReminderPushJob;
use App\Models\Doctor;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Models\PatientPushSubscription;
use App\Services\WebPushService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->webPushService = new WebPushService;
});

it('can generate valid VAPID key pairs', function () {
    $keys = WebPushService::generateVapidKeys();

    expect($keys)->toHaveKeys(['publicKey', 'privateKey']);
    expect($keys['publicKey'])->toBeString()->not->toBeEmpty();
    expect($keys['privateKey'])->toBeString()->not->toBeEmpty();
});

it('enforces privacy: lock screen notification title does not leak drug name or dosage', function () {
    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'علاج سري حساس للغاية',
        'dosage' => '500 مجم',
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => 'pending',
        'unique_key' => 'test_privacy_key',
    ]);

    // Push subscription
    PatientPushSubscription::create([
        'patient_id' => $this->patient->id,
        'endpoint' => 'https://push.example.com/endpoint/test',
        'public_key' => 'test_pub',
        'auth_token' => 'test_auth',
    ]);

    // Run SendMedicationReminderPushJob
    $job = new SendMedicationReminderPushJob($dose);

    // Mock WebPushService to assert payload passed
    $mockPushService = Mockery::mock(WebPushService::class);
    $mockPushService->shouldReceive('sendToPatient')
        ->once()
        ->withArgs(function ($patient, $payload) {
            // Verify title is generic and does NOT contain drug name
            expect($payload['title'])->not->toContain('علاج سري');
            expect($payload['title'])->not->toContain('500 مجم');
            expect($payload['title'])->toContain('تذكير');

            return true;
        });

    $job->handle($mockPushService);
});
