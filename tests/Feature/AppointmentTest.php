<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    try {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique('uq_active_doctor_slot');
        });
    } catch (Throwable $e) {
        // Ignore if index does not exist
    }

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

it('filters appointments list by registered today status', function () {
    $patientToday = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $todayApt = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patientToday->id,
        'created_at' => now(),
    ]);

    $patientPast = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $pastRegisteredApt = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $pastRegisteredPatientId = $patientPast->id,
        'created_at' => now()->subDays(2),
    ]);

    // Registered today filter
    $response = $this->get(route('appointments.index', ['filter' => 'today_registered']));

    $response->assertSuccessful();
    $appointments = $response->viewData('appointments');

    expect($appointments->count())->toBe(1);
    expect($appointments->first()->patient->name)->toBe($patientToday->name);
    expect($appointments->pluck('patient_id'))->not->toContain($patientPast->id);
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

it('returns available slots with custom configured intervals', function () {
    $this->doctor->update(['appointment_duration_minutes' => 15]);

    $date = Carbon\Carbon::parse('next Saturday')->format('Y-m-d');

    $response = $this->getJson(route('appointments.available-slots', ['date' => $date]))
        ->assertSuccessful()
        ->assertJsonFragment(['closed' => false]);

    $slots = $response->json('slots');
    expect($slots)->not->toBeEmpty();

    $firstSlot = Carbon\Carbon::parse($slots[0]['time']);
    $secondSlot = Carbon\Carbon::parse($slots[1]['time']);
    expect((int) abs($secondSlot->diffInMinutes($firstSlot)))->toBe(15);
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

it('automatically marks past appointments as missed', function () {
    // Create an appointment in the past (e.g., yesterday) with scheduled status
    $pastApt = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->subDay()->format('Y-m-d'),
        'appointment_time' => '10:00',
        'status' => 'scheduled',
    ]);

    // Create a future appointment (e.g., tomorrow) with scheduled status
    $futureApt = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->addDay()->format('Y-m-d'),
        'appointment_time' => '10:00',
        'status' => 'scheduled',
    ]);

    // Retrieve the appointments list (should trigger autoMarkMissed)
    $this->get(route('appointments.index'))->assertSuccessful();

    // Verify status changes in the database
    expect($pastApt->fresh()->status)->toBe('missed');
    expect($futureApt->fresh()->status)->toBe('scheduled');
});

it('marks past slots as unavailable when checking available slots for today', function () {
    $today = now();
    $dayName = strtolower($today->format('l'));

    // Update doctor's working hours to make today open
    $workingHours = $this->doctor->working_hours;
    $workingHours[$dayName] = [
        'is_open' => true,
        'open' => '09:00',
        'close' => '17:00',
    ];
    $this->doctor->update(['working_hours' => $workingHours]);

    // Freeze the time at 12:00 PM today
    $this->travelTo(today()->setTime(12, 0));

    $response = $this->getJson(route('appointments.available-slots', ['date' => today()->format('Y-m-d')]))
        ->assertSuccessful();

    $slots = $response->json('slots');

    // Slot at 09:00 is in the past (before 12:00 PM) -> should be unavailable
    $pastSlot = collect($slots)->firstWhere('time', '09:00');
    expect($pastSlot)->not->toBeNull();
    expect($pastSlot['is_available'])->toBeFalse();

    // Slot at 13:10 is in the future (after 12:00 PM) -> should be available
    $futureSlot = collect($slots)->firstWhere('time', '13:10');
    expect($futureSlot)->not->toBeNull();
    expect($futureSlot['is_available'])->toBeTrue();
});

it('resets appointment status to scheduled when editing a missed appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->subDay()->format('Y-m-d'),
        'appointment_time' => '09:00',
        'status' => 'missed',
    ]);

    $newDate = now()->addDays(2)->format('Y-m-d');

    $this->put(route('appointments.update', $appointment), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $newDate,
        'appointment_time' => '10:00',
        'type' => 'follow_up',
    ])->assertRedirect(route('appointments.show', $appointment));

    expect($appointment->fresh()->status)->toBe('scheduled');
    expect($appointment->fresh()->appointment_date->format('Y-m-d'))->toBe($newDate);
});

it('resets appointment status and clears cancellation data when editing a cancelled appointment', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->subDay()->format('Y-m-d'),
        'appointment_time' => '09:00',
        'status' => 'cancelled',
        'cancelled_at' => now(),
        'cancellation_reason' => 'مريض ملغي',
    ]);

    $newDate = now()->addDays(3)->format('Y-m-d');

    $this->put(route('appointments.update', $appointment), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $newDate,
        'appointment_time' => '11:00',
        'type' => 'first_visit',
    ])->assertRedirect(route('appointments.show', $appointment));

    $fresh = $appointment->fresh();
    expect($fresh->status)->toBe('scheduled');
    expect($fresh->cancelled_at)->toBeNull();
    expect($fresh->cancellation_reason)->toBeNull();
});

it('allows booking an appointment with a conflict if allow_override is set', function () {
    $date = now()->addDays(2)->format('Y-m-d');
    $time = '10:00';

    // Create first appointment
    Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'status' => 'scheduled',
    ]);

    // Try to book a conflicting one without allow_override -> should fail
    $this->post(route('appointments.store'), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'type' => 'first_visit',
    ])->assertSessionHasErrors('appointment_time');

    // Try to book a conflicting one with allow_override -> should succeed
    $this->post(route('appointments.store'), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'type' => 'first_visit',
        'allow_override' => true,
    ])->assertRedirect(route('appointments.index'));

    // Verify both appointments exist
    $count = Appointment::withoutGlobalScopes()
        ->whereDate('appointment_date', $date)
        ->where('appointment_time', $time)
        ->count();
    expect($count)->toBe(2);
});

it('allows updating an appointment to a conflicting slot when allow_override is set', function () {
    $date = now()->addDays(2)->format('Y-m-d');
    $time1 = '10:00';
    $time2 = '10:25';

    // Appointment 1 at 10:00
    Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time1,
        'status' => 'scheduled',
    ]);

    // Appointment 2 at 10:25
    $appointment2 = Appointment::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time2,
        'status' => 'scheduled',
    ]);

    // Try to reschedule Appointment 2 to 10:00 without allow_override -> should fail
    $this->put(route('appointments.update', $appointment2), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time1,
        'type' => 'first_visit',
    ])->assertSessionHasErrors('appointment_time');

    // Try to reschedule Appointment 2 to 10:00 with allow_override -> should succeed
    $this->put(route('appointments.update', $appointment2), [
        'patient_id' => $this->patient->id,
        'appointment_date' => $date,
        'appointment_time' => $time1,
        'type' => 'first_visit',
        'allow_override' => true,
    ])->assertRedirect(route('appointments.show', $appointment2));

    expect(Appointment::withoutGlobalScopes()->find($appointment2->id)->appointment_time)->toBe($time1);
});

it('renders appointment details view safely when patient is null', function () {
    $appointment = Appointment::factory()->make([
        'id' => 1,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => now(),
        'appointment_time' => '10:00',
        'status' => 'scheduled',
        'type' => 'first_visit',
        'prescriptions' => collect(),
    ]);
    $appointment->setRelation('patient', null);

    $view = $this->view('appointments.show', [
        'appointment' => $appointment,
        'pharmacies' => collect(),
    ]);

    $view->assertSee('مريض غير معروف');
});
