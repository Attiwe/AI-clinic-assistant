<?php

use App\Events\PrescriptionSent;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Pharmacy;
use App\Models\PharmacyNotification;
use App\Models\Prescription;
use App\Notifications\DoctorAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
    ]);

    $this->pharmacy1 = Pharmacy::factory()->create([
        'email' => 'pharmacy1@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->pharmacy2 = Pharmacy::factory()->create([
        'email' => 'pharmacy2@example.com',
        'password' => Hash::make('password'),
    ]);
});

it('prevents unauthenticated pharmacies from accessing dashboard', function () {
    $this->get(route('pharmacy.dashboard'))
        ->assertRedirect(route('pharmacy.login'));
});

it('allows pharmacies to login with correct credentials', function () {
    $response = $this->post(route('pharmacy.login.post'), [
        'email' => 'pharmacy1@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('pharmacy.dashboard'));
    $this->assertAuthenticatedAs($this->pharmacy1, 'pharmacy');
});

it('rejects pharmacy login with incorrect credentials', function () {
    $response = $this->post(route('pharmacy.login.post'), [
        'email' => 'pharmacy1@example.com',
        'password' => 'wrongpassword',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest('pharmacy');
});

it('associates prescriptions with selected pharmacies and broadcasts PrescriptionSent event', function () {
    Event::fake();

    $this->actingAs($this->doctor);

    $response = $this->post(route('prescriptions.store', $this->appointment), [
        'medication_name' => 'Panadol Extra',
        'dosage' => '500mg',
        'frequency' => 'Twice daily',
        'duration' => '3 days',
        'pharmacy_ids' => [$this->pharmacy1->id, $this->pharmacy2->id],
    ]);

    $response->assertRedirect();

    $prescription = Prescription::first();
    expect($prescription->medication_name)->toBe('Panadol Extra');

    // Assert pivot records created
    $this->assertDatabaseHas('prescription_pharmacy', [
        'prescription_id' => $prescription->id,
        'pharmacy_id' => $this->pharmacy1->id,
        'status' => 'sent',
    ]);

    $this->assertDatabaseHas('prescription_pharmacy', [
        'prescription_id' => $prescription->id,
        'pharmacy_id' => $this->pharmacy2->id,
        'status' => 'sent',
    ]);

    // Assert events broadcasted
    Event::assertDispatched(PrescriptionSent::class, function ($event) use ($prescription) {
        return $event->id === $prescription->id && $event->pharmacy_id === $this->pharmacy1->id;
    });

    Event::assertDispatched(PrescriptionSent::class, function ($event) use ($prescription) {
        return $event->id === $prescription->id && $event->pharmacy_id === $this->pharmacy2->id;
    });
});

it('shows prescriptions on the pharmacy dashboard', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $prescription->pharmacies()->attach($this->pharmacy1->id, ['status' => 'sent']);

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->get(route('pharmacy.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Amoxicillin');
});

it('marks prescription status as viewed when pharmacy details page is accessed', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $prescription->pharmacies()->attach($this->pharmacy1->id, ['status' => 'sent']);

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->get(route('pharmacy.prescriptions.show', $prescription->id));

    $response->assertStatus(200);
    $response->assertSee('Amoxicillin');

    $this->assertDatabaseHas('prescription_pharmacy', [
        'prescription_id' => $prescription->id,
        'pharmacy_id' => $this->pharmacy1->id,
        'status' => 'viewed',
    ]);
});

it('marks prescription as completed when pharmacy completes it', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $prescription->pharmacies()->attach($this->pharmacy1->id, ['status' => 'viewed']);

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->post(route('pharmacy.prescriptions.complete', $prescription->id));

    $response->assertRedirect(route('pharmacy.prescriptions.show', $prescription->id));

    $this->assertDatabaseHas('prescription_pharmacy', [
        'prescription_id' => $prescription->id,
        'pharmacy_id' => $this->pharmacy1->id,
        'status' => 'completed',
    ]);
});

it('allows doctors to dispatch existing prescriptions of an appointment to selected pharmacies', function () {
    Event::fake();

    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $this->actingAs($this->doctor);

    $response = $this->post(route('prescriptions.dispatch', $this->appointment), [
        'pharmacy_ids' => [$this->pharmacy1->id, $this->pharmacy2->id],
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('prescription_pharmacy', [
        'prescription_id' => $prescription->id,
        'pharmacy_id' => $this->pharmacy1->id,
        'status' => 'sent',
    ]);

    $this->assertDatabaseHas('prescription_pharmacy', [
        'prescription_id' => $prescription->id,
        'pharmacy_id' => $this->pharmacy2->id,
        'status' => 'sent',
    ]);

    Event::assertDispatched(PrescriptionSent::class, function ($event) use ($prescription) {
        return $event->id === $prescription->id && $event->pharmacy_id === $this->pharmacy1->id;
    });
});

it('creates a database pharmacy notification when prescription is stored', function () {
    $this->actingAs($this->doctor);

    $this->post(route('prescriptions.store', $this->appointment), [
        'medication_name' => 'Panadol Extra',
        'dosage' => '500mg',
        'frequency' => 'Twice daily',
        'duration' => '3 days',
        'pharmacy_ids' => [$this->pharmacy1->id],
    ]);

    $this->assertDatabaseHas('pharmacy_notifications', [
        'pharmacy_id' => $this->pharmacy1->id,
        'type' => 'new_prescription',
        'title' => 'روشتة طبية جديدة',
    ]);
});

it('creates a database pharmacy notification when prescription is manually dispatched', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $this->actingAs($this->doctor);

    $this->post(route('prescriptions.dispatch', $this->appointment), [
        'pharmacy_ids' => [$this->pharmacy1->id],
    ]);

    $this->assertDatabaseHas('pharmacy_notifications', [
        'pharmacy_id' => $this->pharmacy1->id,
        'type' => 'new_prescription',
        'title' => 'روشتة طبية جديدة',
    ]);
});

it('sends doctor notification when prescription is completed by pharmacy', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $prescription->pharmacies()->attach($this->pharmacy1->id, ['status' => 'viewed']);

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->post(route('pharmacy.prescriptions.complete', $prescription->id));

    $response->assertRedirect(route('pharmacy.prescriptions.show', $prescription->id));

    $this->assertDatabaseHas('doctor_notifications', [
        'doctor_id' => $this->doctor->id,
        'title' => 'تم صرف الدواء بنجاح',
    ]);
});

it('allows pharmacy to view and read notifications', function () {
    $notification = PharmacyNotification::create([
        'pharmacy_id' => $this->pharmacy1->id,
        'type' => 'new_prescription',
        'title' => 'روشتة جديدة',
        'body' => 'تفاصيل الروشتة',
        'data' => ['prescription_id' => 1],
    ]);

    $this->actingAs($this->pharmacy1, 'pharmacy');

    $response = $this->get(route('pharmacy.notifications'));
    $response->assertStatus(200);
    $response->assertSee('روشتة جديدة');

    $this->post(route('pharmacy.notifications.read', $notification->id))
        ->assertRedirect();

    $notification->refresh();
    expect($notification->read_at)->not->toBeNull();
});

it('allows pharmacy to sync/poll prescriptions and stats in real-time', function () {
    $prescription = Prescription::create([
        'appointment_id' => $this->appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Amoxicillin',
        'dosage' => '500mg',
        'frequency' => 'Every 8 hours',
        'prescription_date' => now(),
    ]);

    $prescription->pharmacies()->attach($this->pharmacy1->id, ['status' => 'sent']);

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->get(route('pharmacy.prescriptions.sync'));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'prescriptions' => [
            '*' => [
                'id',
                'prescription_date',
                'patient_name',
                'patient_phone',
                'doctor_name',
                'medication_name',
                'dosage',
                'frequency',
                'status',
                'detail_url',
            ],
        ],
        'unread_notifications_count',
        'stat_pending',
        'stat_viewed',
        'stat_completed',
    ]);
});

it('allows doctor to sync/poll notifications in real-time', function () {
    $this->doctor->notify(new DoctorAlertNotification(
        'تنبيه جديد',
        'محتوى التنبيه',
        'normal',
        ['some' => 'data']
    ));

    $response = $this->actingAs($this->doctor)
        ->get(route('notifications.sync'));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'unread_count',
        'notifications' => [
            '*' => [
                'id',
                'title',
                'body',
                'priority',
                'created_at_human',
                'is_read',
            ],
        ],
    ]);
});

it('allows doctor to delete a notification', function () {
    $this->doctor->notify(new DoctorAlertNotification(
        'تنبيه جديد',
        'محتوى التنبيه',
        'normal',
        []
    ));

    $notification = $this->doctor->notifications()->first();
    expect($notification)->not->toBeNull();

    $response = $this->actingAs($this->doctor)
        ->delete(route('notifications.destroy', $notification->id));

    $response->assertRedirect();
    expect($this->doctor->notifications()->count())->toBe(0);
});

it('allows doctor to bulk delete notifications', function () {
    $this->doctor->notify(new DoctorAlertNotification('تنبيه 1', 'محتوى 1', 'normal', []));
    $this->doctor->notify(new DoctorAlertNotification('تنبيه 2', 'محتوى 2', 'normal', []));

    $notificationIds = $this->doctor->notifications()->pluck('id')->toArray();
    expect(count($notificationIds))->toBe(2);

    $response = $this->actingAs($this->doctor)
        ->post(route('notifications.bulk-destroy'), [
            'ids' => $notificationIds,
        ]);

    $response->assertRedirect();
    expect($this->doctor->notifications()->count())->toBe(0);
});

it('allows pharmacy to delete a notification', function () {
    $notification = PharmacyNotification::create([
        'pharmacy_id' => $this->pharmacy1->id,
        'type' => 'new_prescription',
        'title' => 'روشتة جديدة',
        'body' => 'محتوى روشتة',
        'data' => [],
    ]);

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->delete(route('pharmacy.notifications.destroy', $notification->id));

    $response->assertRedirect();
    expect($this->pharmacy1->notifications()->count())->toBe(0);
});

it('allows pharmacy to bulk delete notifications', function () {
    $n1 = PharmacyNotification::create([
        'pharmacy_id' => $this->pharmacy1->id,
        'type' => 'new_prescription',
        'title' => 'روشتة 1',
        'body' => 'محتوى 1',
        'data' => [],
    ]);

    $n2 = PharmacyNotification::create([
        'pharmacy_id' => $this->pharmacy1->id,
        'type' => 'new_prescription',
        'title' => 'روشتة 2',
        'body' => 'محتوى 2',
        'data' => [],
    ]);

    $notificationIds = [$n1->id, $n2->id];

    $response = $this->actingAs($this->pharmacy1, 'pharmacy')
        ->post(route('pharmacy.notifications.bulk-destroy'), [
            'ids' => $notificationIds,
        ]);

    $response->assertRedirect();
    expect($this->pharmacy1->notifications()->count())->toBe(0);
});
