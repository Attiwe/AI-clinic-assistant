<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can extend follow-up duration for active follow-up', function () {
    $doctor = Doctor::factory()->create(['follow_up_duration_days' => 7]);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctor->id,
        'patient_id' => $patient->id,
        'status' => 'completed',
    ]);

    $followUp = FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->subDays(2),
        'duration_days' => 7,
        'expires_at' => now()->addDays(5),
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    $response = $this->actingAs($doctor)
        ->post(route('follow-ups.extend', $followUp), ['days' => 7]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $followUp->refresh();
    expect($followUp->isExpired())->toBeFalse()
        ->and($followUp->portal_chat_enabled)->toBeTrue()
        ->and($followUp->expires_at->greaterThan(now()->addDays(11)))->toBeTrue();
});

it('can extend and re-activate expired follow-up', function () {
    $doctor = Doctor::factory()->create(['follow_up_duration_days' => 7]);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctor->id,
        'patient_id' => $patient->id,
        'status' => 'completed',
    ]);

    $followUp = FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->subDays(20),
        'duration_days' => 7,
        'expires_at' => now()->subDays(13),
        'status' => 'sent',
        'portal_chat_enabled' => false,
    ]);

    expect($followUp->isExpired())->toBeTrue();

    $response = $this->actingAs($doctor)
        ->post(route('follow-ups.extend', $followUp), ['days' => 7]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $followUp->refresh();
    expect($followUp->isExpired())->toBeFalse()
        ->and($followUp->portal_chat_enabled)->toBeTrue()
        ->and($followUp->expires_at->greaterThan(now()->addDays(6)))->toBeTrue();
});

it('cannot extend follow-up belonging to another doctor', function () {
    $doctorA = Doctor::factory()->create();
    $doctorB = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctorA->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctorA->id,
        'patient_id' => $patient->id,
    ]);

    $followUp = FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctorA->id,
        'scheduled_at' => now(),
    ]);

    $response = $this->actingAs($doctorB)
        ->post(route('follow-ups.extend', $followUp), ['days' => 7]);

    $response->assertNotFound();
});

it('validates days when extending follow-up duration', function () {
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctor->id,
        'patient_id' => $patient->id,
    ]);

    $followUp = FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now(),
    ]);

    $response = $this->actingAs($doctor)
        ->post(route('follow-ups.extend', $followUp), ['days' => 0]);

    $response->assertSessionHasErrors('days');
});
