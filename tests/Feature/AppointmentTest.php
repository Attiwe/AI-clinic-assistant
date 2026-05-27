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

it('archives an appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $this->delete(route('appointments.destroy', $appointment))
        ->assertRedirect(route('appointments.index'));

    expect(Appointment::find($appointment->id))->toBeNull();
});

it('restores an archived appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);
    $appointment->delete();

    $this->post(route('appointments.restore', $appointment->id))
        ->assertRedirect(route('appointments.index', ['filter' => 'archived']));

    expect(Appointment::find($appointment->id))->not->toBeNull();
});

it('force deletes an archived appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);
    $appointment->delete();

    $this->delete(route('appointments.force-delete', $appointment->id))
        ->assertRedirect(route('appointments.index', ['filter' => 'archived']));

    expect(Appointment::withTrashed()->find($appointment->id))->toBeNull();
});

it('filters appointments list by archived status', function () {
    $activeApt = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);
    $archivedApt = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);
    $archivedApt->delete();

    // Default active filter
    $this->get(route('appointments.index'))
        ->assertSuccessful()
        ->assertSee($activeApt->patient->name);

    // Archived filter
    $this->get(route('appointments.index', ['filter' => 'archived']))
        ->assertSuccessful()
        ->assertSee($archivedApt->patient->name);
});

it('detects scheduling conflicts via check-conflict endpoint', function () {
    $date = now()->addDay()->format('Y-m-d');
    $time = '11:00';

    Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'status' => 'scheduled',
    ]);

    // Checking same slot should report a conflict
    $this->postJson(route('appointments.check-conflict'), [
        'appointment_date' => $date,
        'appointment_time' => $time,
    ])->assertSuccessful()
        ->assertJson(['conflict' => true]);

    // Checking a different time should not report a conflict
    $this->postJson(route('appointments.check-conflict'), [
        'appointment_date' => $date,
        'appointment_time' => '12:00',
    ])->assertSuccessful()
        ->assertJson(['conflict' => false]);
});

it('ignores conflict when excluding the current appointment id during check-conflict', function () {
    $date = now()->addDay()->format('Y-m-d');
    $time = '11:00';

    $appointment = Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'status' => 'scheduled',
    ]);

    // Checking same slot with exclude_id should NOT report a conflict (useful for editing)
    $this->postJson(route('appointments.check-conflict'), [
        'appointment_date' => $date,
        'appointment_time' => $time,
        'exclude_id' => $appointment->id,
    ])->assertSuccessful()
        ->assertJson(['conflict' => false]);
});

it('returns available slots with 25-minute intervals', function () {
    // The doctor has Saturday as open in default factory
    // Let's find the next Saturday
    $date = Carbon\Carbon::parse('next Saturday')->format('Y-m-d');

    $response = $this->getJson(route('appointments.available-slots', ['date' => $date]))
        ->assertSuccessful()
        ->assertJsonFragment(['closed' => false]);

    $slots = $response->json('slots');
    expect($slots)->not->toBeEmpty();

    // Check that intervals are 25 minutes apart
    $firstSlot = Carbon\Carbon::parse($slots[0]['time']);
    $secondSlot = Carbon\Carbon::parse($slots[1]['time']);
    expect((int) abs($secondSlot->diffInMinutes($firstSlot)))->toBe(25);
});

it('marks booked slots as unavailable in available-slots response', function () {
    $date = Carbon\Carbon::parse('next Saturday')->format('Y-m-d');

    // First, book a slot at 09:25
    Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => '09:25',
        'status' => 'scheduled',
    ]);

    $response = $this->getJson(route('appointments.available-slots', ['date' => $date]))
        ->assertSuccessful();

    $slots = $response->json('slots');
    $bookedSlot = collect($slots)->firstWhere('time', '09:25');

    expect($bookedSlot)->not->toBeNull();
    expect($bookedSlot['is_available'])->toBeFalse();
});

it('marks booked slots as available when using exclude_id in available-slots', function () {
    $date = Carbon\Carbon::parse('next Saturday')->format('Y-m-d');

    $appointment = Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => '09:25',
        'status' => 'scheduled',
    ]);

    $response = $this->getJson(route('appointments.available-slots', [
        'date' => $date,
        'exclude_id' => $appointment->id,
    ]))->assertSuccessful();

    $slots = $response->json('slots');
    $bookedSlot = collect($slots)->firstWhere('time', '09:25');

    expect($bookedSlot)->not->toBeNull();
    expect($bookedSlot['is_available'])->toBeTrue();
});

it('reports closed clinic status on closed days', function () {
    // Friday is closed in default factory
    $date = Carbon\Carbon::parse('next Friday')->format('Y-m-d');

    $this->getJson(route('appointments.available-slots', ['date' => $date]))
        ->assertSuccessful()
        ->assertJson([
            'closed' => true,
            'slots' => [],
        ]);
});

it('exports appointments to excel', function () {
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $response = $this->get(route('appointments.export.excel'))
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    $content = $response->streamedContent();
    expect($content)->toContain('المريض')
        ->toContain('تاريخ الموعد')
        ->toContain($this->patient->name);
});

it('exports appointments to pdf view', function () {
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $this->get(route('appointments.export.pdf'))
        ->assertSuccessful()
        ->assertViewIs('appointments.export-pdf')
        ->assertSee($this->patient->name);
});
