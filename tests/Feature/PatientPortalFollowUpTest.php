<?php

use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Services\PatientPortalTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\get;

uses(RefreshDatabase::class);

it('keeps expired follow-up visible when patient portal is opened', function () {
    // Create a doctor and patient
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);

    // Create a follow-up that is expired (scheduled_at in past beyond duration)
    $followUp = FollowUp::factory()->create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'status' => 'pending',
        // schedule far in past to ensure expiration
        'scheduled_at' => now()->subDays(30),
        'portal_chat_enabled' => true,
    ]);

    // Generate token for patient portal
    $tokenService = app(PatientPortalTokenService::class);
    $token = $tokenService->generateToken($patient);

    // Open the portal
    get(route('patient-portal.show', ['token' => $token]));

    // The follow-up should NOT be soft deleted — it stays active
    $fresh = $followUp->fresh();
    expect($fresh)->not->toBeNull();
    expect($fresh->trashed())->toBeFalse();
});
