<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\StaffMember;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('allows doctor to create medication schedule', function () {
    $this->actingAs($this->doctor);

    $response = $this->post(route('medication-schedules.store', $this->patient), [
        'medication_name' => 'بنادول 500',
        'dosage' => 'قرص واحد',
        'instructions' => 'بعد الأكل',
        'frequency_type' => 'daily',
        'dose_times' => ['08:00', '20:00'],
        'starts_at' => today()->toDateString(),
        'ends_at' => today()->addDays(7)->toDateString(),
        'auto_remind' => 1,
    ]);

    $response->assertRedirect(route('patients.show', $this->patient));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('medication_schedules', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'بنادول 500',
        'frequency_type' => 'daily',
        'is_active' => true,
    ]);
});

it('allows staff with prescriptions.manage permission to manage schedules', function () {
    $staff = StaffMember::factory()->create([
        'doctor_id' => $this->doctor->id,
        'permissions' => ['prescriptions.manage', 'prescriptions.view'],
    ]);

    $this->actingAs($staff, 'staff');

    $response = $this->post(route('medication-schedules.store', $this->patient), [
        'medication_name' => 'أوميبريزول 20',
        'dosage' => 'كبسولة',
        'frequency_type' => 'daily',
        'dose_times' => ['08:00'],
        'starts_at' => today()->toDateString(),
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('medication_schedules', [
        'medication_name' => 'أوميبريزول 20',
    ]);
});

it('denies staff without prescriptions.manage permission', function () {
    $staff = StaffMember::factory()->create([
        'doctor_id' => $this->doctor->id,
        'permissions' => ['patients.view'],
    ]);

    $this->actingAs($staff, 'staff');

    $response = $this->post(route('medication-schedules.store', $this->patient), [
        'medication_name' => 'بنادول 500',
        'frequency_type' => 'daily',
        'starts_at' => today()->toDateString(),
    ]);

    $response->assertForbidden();
});

it('prevents doctor from accessing or modifying another doctors patient schedule', function () {
    $otherDoctor = Doctor::factory()->create();
    $this->actingAs($otherDoctor);

    $response = $this->post(route('medication-schedules.store', $this->patient), [
        'medication_name' => 'علاج غير مصرح',
        'frequency_type' => 'daily',
        'starts_at' => today()->toDateString(),
    ]);

    $response->assertNotFound();
});

it('deactivates schedules and future doses when prescription is deleted', function () {
    $appointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $prescription = Prescription::create([
        'appointment_id' => $appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'كونكور 5',
        'prescription_date' => today(),
    ]);

    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_id' => $prescription->id,
        'is_active' => true,
    ]);

    // Create a future pending dose
    $schedule->doseLogs()->create([
        'scheduled_at' => now()->addDays(2),
        'status' => 'pending',
        'unique_key' => 'test_key_future',
    ]);

    // Delete prescription
    $prescription->delete();

    $schedule->refresh();
    expect($schedule->is_active)->toBeFalse();
    expect($schedule->doseLogs()->where('status', 'pending')->count())->toBe(0);
});
