<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('lists appointments', function () {
    Appointment::factory()->count(3)->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $this->get(route('appointments.index'))->assertSuccessful();
});

it('shows create appointment form', function () {
    $this->get(route('appointments.create'))->assertSuccessful();
});

it('creates a new appointment', function () {
    $this->post(route('appointments.store'), [
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->addDay()->format('Y-m-d'),
        'appointment_time' => '10:00',
        'type' => 'first_visit',
    ])->assertRedirect(route('appointments.index'));

    $this->assertDatabaseHas('appointments', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);
});

it('prevents double booking', function () {
    $date = now()->addDay()->format('Y-m-d');

    Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => '10:00',
        'status' => 'scheduled',
    ]);

    $this->post(route('appointments.store'), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => '10:00',
        'type' => 'follow_up',
    ]);

    expect(Appointment::withoutGlobalScopes()->where('doctor_id', $this->doctor->id)->whereDate('appointment_date', $date)->where('appointment_time', '10:00')->count())->toEqual(1);
});

it('shows appointment details', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $this->get(route('appointments.show', $appointment))
        ->assertSuccessful()
        ->assertSee($this->patient->name);
});

it('cancels an appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'status' => 'scheduled',
    ]);

    $this->post(route('appointments.cancel', $appointment), [
        'reason' => 'الغاء بسبب ظرف طارئ',
    ])->assertSessionHas('success');

    expect($appointment->fresh()->status)->toBe('cancelled');
});

it('completes an appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'status' => 'scheduled',
    ]);

    $this->post(route('appointments.complete', $appointment), [
        'diagnosis' => 'التهاب بسيط',
        'notes' => 'يحتاج متابعة بعد أسبوع',
    ])->assertSessionHas('success');

    expect($appointment->fresh()->status)->toBe('completed');
});

it('prevents accessing another doctors appointment', function () {
    $otherDoctor = Doctor::factory()->create();
    $appointment = Appointment::factory()->create([
        'doctor_id' => $otherDoctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $this->get(route('appointments.show', $appointment))->assertNotFound();
});
