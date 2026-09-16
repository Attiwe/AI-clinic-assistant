<?php

use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('creates a manual follow-up from patient profile', function () {
    $response = $this->post(route('follow-ups.store'), [
        'patient_id' => $this->patient->id,
        'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        'message_sent' => 'كيف حالك بعد الزيارة؟',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('follow_ups', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'type' => 'manual',
        'status' => 'pending',
        'appointment_id' => null,
        'message_sent' => 'كيف حالك بعد الزيارة؟',
    ]);
});

it('creates a manual follow-up without a message', function () {
    $response = $this->post(route('follow-ups.store'), [
        'patient_id' => $this->patient->id,
        'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $followUp = FollowUp::where('patient_id', $this->patient->id)->first();
    expect($followUp)->not->toBeNull()
        ->and($followUp->type)->toBe('manual')
        ->and($followUp->appointment_id)->toBeNull();
});

it('rejects follow-up with past scheduled_at', function () {
    $response = $this->post(route('follow-ups.store'), [
        'patient_id' => $this->patient->id,
        'scheduled_at' => now()->subHour()->format('Y-m-d H:i:s'),
    ]);

    $response->assertSessionHasErrors('scheduled_at');
});

it('rejects follow-up for another doctor patient', function () {
    $otherDoctor = Doctor::factory()->create();
    $otherPatient = Patient::factory()->create(['doctor_id' => $otherDoctor->id]);

    $response = $this->post(route('follow-ups.store'), [
        'patient_id' => $otherPatient->id,
        'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
    ]);

    $response->assertStatus(404);
});

it('shows follow-up button on patient profile', function () {
    $response = $this->get(route('patients.show', $this->patient));

    $response->assertSuccessful()
        ->assertSee('إضافة متابعة');
});
