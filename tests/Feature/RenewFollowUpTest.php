<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can renew follow-up for patient with expired follow-up', function () {
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctor->id,
        'patient_id' => $patient->id,
        'status' => 'completed',
    ]);

    // Create an expired follow-up (scheduled far in the past)
    FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->subDays(30),
        'status' => 'replied',
    ]);

    $response = $this->actingAs($doctor)
        ->post(route('follow-ups.renew', $patient), ['days' => 7]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('follow_ups', [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'status' => 'pending',
        'type' => 'post_visit_checkin',
    ]);
});

it('cannot renew follow-up when active follow-up exists', function () {
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctor->id,
        'patient_id' => $patient->id,
        'status' => 'completed',
    ]);

    // Create an active (non-expired) follow-up
    FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->addDays(3),
        'status' => 'pending',
    ]);

    $response = $this->actingAs($doctor)
        ->post(route('follow-ups.renew', $patient), ['days' => 7]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

it('cannot renew follow-up without existing appointment', function () {
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);

    $response = $this->actingAs($doctor)
        ->post(route('follow-ups.renew', $patient), ['days' => 7]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

it('shows follow-up status card on patient show page', function () {
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);

    $response = $this->actingAs($doctor)
        ->get(route('patients.show', $patient));

    $response->assertSuccessful();
    $response->assertSee('متابعة المريض');
});
