<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'status' => 'completed',
    ]);
});

it('lists follow-ups', function () {
    FollowUp::factory()->count(3)->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
    ]);

    $this->get(route('follow-ups.index'))->assertSuccessful();
});

it('shows follow-up details', function () {
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
    ]);

    $this->get(route('follow-ups.show', $followUp))->assertSuccessful();
});

it('marks a follow-up as reviewed', function () {
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'requires_doctor_review' => true,
        'patient_reply' => 'أشعر بتحسن',
    ]);

    $this->post(route('follow-ups.review', $followUp))
        ->assertSessionHas('success');

    expect($followUp->fresh()->doctor_reviewed_at)->not->toBeNull();
    expect($followUp->fresh()->requires_doctor_review)->toBeFalse();
});

it('prevents accessing another doctors follow-up', function () {
    $otherDoctor = Doctor::factory()->create();
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $otherDoctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
    ]);

    $this->get(route('follow-ups.show', $followUp))->assertNotFound();
});
