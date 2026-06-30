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

it('disables portal AI chat and returns chat_closed when follow-up has expired', function () {
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);

    $followUp = FollowUp::factory()->create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'status' => 'sent',
        'scheduled_at' => now()->subDays(10), // past 7 days duration
        'portal_chat_enabled' => true,
    ]);

    $tokenService = app(PatientPortalTokenService::class);
    $token = $tokenService->generateToken($patient);

    // 1. Assert history returns chat_closed true
    $historyResponse = get(route('patient-portal.chat.history', $token));
    $historyResponse->assertSuccessful();
    $historyResponse->assertJsonFragment(['chat_closed' => true]);

    // 2. Assert sending message returns chat_closed true and warning response
    $sendResponse = $this->postJson(route('patient-portal.chat.send', $token), [
        'message' => 'مرحباً، هل يمكنني الاستفسار عن العلاج؟',
    ]);
    $sendResponse->assertSuccessful();
    $sendResponse->assertJsonFragment([
        'chat_closed' => true,
        'reply' => 'عذراً، فترة المتابعة انتهت. لو محتاج مساعدة، تواصل مع العيادة لحجز موعد جديد. 🏥',
    ]);
});
