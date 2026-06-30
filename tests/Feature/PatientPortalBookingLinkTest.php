<?php

use App\Contracts\Services\AIServiceInterface;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Services\AI\AIPromptBuilder;
use App\Services\PatientPortalTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create(['booking_slug' => 'dr-ahmed']);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->tokenService = new PatientPortalTokenService;
});

it('includes booking URL in portal AI system prompt when doctor has booking_slug', function () {
    $bookingUrl = url('/book/dr-ahmed');

    $prompt = AIPromptBuilder::buildPatientPortalSystemPrompt(
        'أحمد',
        $this->doctor->name,
        $this->doctor->specialty ?? '',
        'بيانات المريض',
        $bookingUrl
    );

    expect($prompt)->toContain('BOOKING / APPOINTMENT SCHEDULING');
    expect($prompt)->toContain($bookingUrl);
});

it('omits booking URL from prompt when doctor has no booking_slug', function () {
    $prompt = AIPromptBuilder::buildPatientPortalSystemPrompt(
        'أحمد',
        $this->doctor->name,
        $this->doctor->specialty ?? '',
        'بيانات المريض',
        null
    );

    expect($prompt)->toContain('BOOKING / APPOINTMENT SCHEDULING');
    expect($prompt)->not->toContain('/book/');
});

it('returns AI reply with booking link when patient asks about booking', function () {
    $token = $this->tokenService->generateToken($this->patient);

    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    $bookingUrl = url('/book/dr-ahmed');

    // Mock AI service
    $aiMock = Mockery::mock(AIServiceInterface::class);
    // 1st call: escalation classification
    $aiMock->shouldReceive('chat')
        ->once()
        ->andReturn(json_encode(['action' => 'respond', 'reason' => 'سؤال عن الحجز']));
    // 2nd call: actual response with booking link
    $aiMock->shouldReceive('chat')
        ->once()
        ->andReturn("تقدر تحجز موعدك أونلاين من هنا: {$bookingUrl} 📅");

    $this->app->instance(AIServiceInterface::class, $aiMock);

    $response = $this->postJson(route('patient-portal.chat.send', $token), [
        'message' => 'عايز احجز موعد',
    ]);

    $response->assertSuccessful();
    $response->assertJsonFragment(['escalated' => false]);
    expect($response->json('reply'))->toContain($bookingUrl);
});
