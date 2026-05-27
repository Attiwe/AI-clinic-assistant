<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);
});

it('creates a single prescription', function () {
    $this->post(route('prescriptions.store', $this->appointment), [
        'medication_name' => 'Panadol',
        'dosage' => '500mg',
        'frequency' => '3 times daily',
        'duration' => '5 days',
        'instructions' => 'Take after food',
    ])->assertRedirect();

    $this->assertDatabaseHas('prescriptions', [
        'appointment_id' => $this->appointment->id,
        'medication_name' => 'Panadol',
        'dosage' => '500mg',
        'doctor_id' => $this->doctor->id,
    ]);
});

it('creates multiple prescriptions at once', function () {
    $this->post(route('prescriptions.store', $this->appointment), [
        'medications' => [
            [
                'medication_name' => 'Aspirin',
                'dosage' => '100mg',
                'frequency' => 'Once daily',
                'duration' => '10 days',
                'instructions' => 'With dinner',
            ],
            [
                'medication_name' => 'Amoxicillin',
                'dosage' => '500mg',
                'frequency' => 'Every 8 hours',
                'duration' => '7 days',
                'instructions' => 'Complete the course',
            ],
        ],
    ])->assertRedirect();

    $this->assertDatabaseHas('prescriptions', [
        'appointment_id' => $this->appointment->id,
        'medication_name' => 'Aspirin',
    ]);

    $this->assertDatabaseHas('prescriptions', [
        'appointment_id' => $this->appointment->id,
        'medication_name' => 'Amoxicillin',
    ]);
});

it('updates an existing prescription', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Panadol',
        'dosage' => '500mg',
        'frequency' => '3 times daily',
        'prescription_date' => now(),
    ]);

    $this->put(route('prescriptions.update', $prescription), [
        'medication_name' => 'Panadol Extra',
        'dosage' => '1000mg',
        'frequency' => '2 times daily',
        'duration' => '3 days',
        'instructions' => 'Take when necessary',
    ])->assertRedirect();

    $this->assertDatabaseHas('prescriptions', [
        'id' => $prescription->id,
        'medication_name' => 'Panadol Extra',
        'dosage' => '1000mg',
    ]);
});

it('deletes an existing prescription', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Panadol',
        'dosage' => '500mg',
        'frequency' => '3 times daily',
        'prescription_date' => now(),
    ]);

    $this->delete(route('prescriptions.destroy', $prescription))
        ->assertRedirect();

    $this->assertDatabaseMissing('prescriptions', [
        'id' => $prescription->id,
    ]);
});

it('prevents other doctors from updating a prescription', function () {
    $otherDoctor = Doctor::factory()->create();
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Panadol',
        'dosage' => '500mg',
        'frequency' => '3 times daily',
        'prescription_date' => now(),
    ]);

    $this->actingAs($otherDoctor);

    $this->put(route('prescriptions.update', $prescription), [
        'medication_name' => 'Panadol Extra',
        'dosage' => '1000mg',
        'frequency' => '2 times daily',
    ])->assertNotFound();

    expect($prescription->fresh()->medication_name)->toBe('Panadol');
});

it('prevents other doctors from deleting a prescription', function () {
    $otherDoctor = Doctor::factory()->create();
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Panadol',
        'dosage' => '500mg',
        'frequency' => '3 times daily',
        'prescription_date' => now(),
    ]);

    $this->actingAs($otherDoctor);

    $this->delete(route('prescriptions.destroy', $prescription))
        ->assertNotFound();

    $this->assertDatabaseHas('prescriptions', [
        'id' => $prescription->id,
    ]);
});
