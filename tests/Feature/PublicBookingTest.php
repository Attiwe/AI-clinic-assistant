<?php

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'booking_slug' => 'dr-test',
        'subscription_plan' => 'pro',
        'subscription_ends_at' => now()->addMonths(6),
        'is_active' => true,
        'appointment_duration_minutes' => 30,
        'working_hours' => [
            'saturday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
            'sunday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
            'monday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
            'tuesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
            'wednesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
            'thursday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
            'friday' => ['open' => null, 'close' => null, 'is_open' => false],
        ],
    ]);

    $this->branch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_active' => true,
        'is_default' => true,
        'working_hours' => $this->doctor->working_hours,
    ]);
});

it('shows the booking page for a valid slug', function () {
    $response = $this->get('/book/dr-test');

    $response->assertStatus(200);
    $response->assertViewIs('public.booking.show');
    $response->assertViewHas('doctor');
    $response->assertViewHas('branch');
});

it('returns 404 for unknown slug', function () {
    $this->get('/book/no-such-doctor')->assertNotFound();
});

it('shows doctor clinic hours notice and allows patient booking when online slots are disabled', function () {
    $this->doctor->update([
        'online_booking_enabled' => false,
        'clinic_working_hours_text' => 'من الساعة 12 ظهراً إلى 9 مساءً',
    ]);

    $response = $this->get('/book/dr-test');

    $response->assertStatus(200);
    $response->assertViewIs('public.booking.show');
    $response->assertSee('من الساعة 12 ظهراً إلى 9 مساءً');

    $tomorrow = now()->addDay()->toDateString();

    $postResponse = $this->post('/book/dr-test', [
        'phone' => '01012345678',
        'name' => 'سامي أحمد',
        'address' => 'القاهرة',
        'gender' => 'male',
        'appointment_date' => $tomorrow,
    ]);

    $postResponse->assertRedirect();
    $this->assertDatabaseHas('patients', [
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'name' => 'سامي أحمد',
    ]);
});

it('shows unavailable page when subscription expired', function () {
    $this->doctor->update(['subscription_ends_at' => now()->subDay()]);

    $response = $this->get('/book/dr-test');

    $response->assertStatus(200);
    $response->assertViewIs('public.booking.unavailable');
});

it('books an appointment for a new patient and creates a patient record', function () {
    $tomorrow = now()->addDay()->toDateString();

    $response = $this->post('/book/dr-test', [
        'phone' => '01012345678',
        'name' => 'محمد علي',
        'address' => 'القاهرة، مصر',
        'gender' => 'male',
        'appointment_date' => $tomorrow,
        'appointment_time' => '10:00:00',
        'type' => 'first_visit',
        'notes' => null,
    ]);

    $appointment = Appointment::latest()->first();
    $response->assertRedirect(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $appointment->id,
        'token' => $appointment->share_token,
    ]));

    $this->assertDatabaseHas('patients', [
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'name' => 'محمد علي',
        'address' => 'القاهرة، مصر',
        'gender' => 'male',
    ]);

    $this->assertDatabaseHas('appointments', [
        'doctor_id' => $this->doctor->id,
        'appointment_date' => $tomorrow.' 00:00:00',
        'appointment_time' => '10:00:00',
        'booking_source' => 'online',
        'status' => 'scheduled',
    ]);
});

it('books for existing patient without requiring name', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01099887766',
        'name' => 'فاطمة أحمد',
    ]);

    $tomorrow = now()->addDay()->toDateString();

    $response = $this->post('/book/dr-test', [
        'phone' => '01099887766',
        'appointment_date' => $tomorrow,
        'appointment_time' => '11:00:00',
        'type' => 'follow_up',
    ]);

    $appointment = Appointment::latest()->first();
    $response->assertRedirect(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $appointment->id,
        'token' => $appointment->share_token,
    ]));

    // Patient count should not increase
    $this->assertEquals(1, Patient::where('doctor_id', $this->doctor->id)->where('phone', '01099887766')->count());
});

it('rejects booking if name is missing for new patient', function () {
    $tomorrow = now()->addDay()->toDateString();

    $response = $this->post('/book/dr-test', [
        'phone' => '01011223344',
        'name' => '',
        'address' => 'الجيزة',
        'gender' => 'male',
        'appointment_date' => $tomorrow,
        'appointment_time' => '12:00:00',
    ]);

    $response->assertSessionHasErrors('name');
});

it('rejects booking if address is missing for new patient', function () {
    $tomorrow = now()->addDay()->toDateString();

    $response = $this->post('/book/dr-test', [
        'phone' => '01011223344',
        'name' => 'أحمد حسن',
        'address' => '',
        'gender' => 'male',
        'appointment_date' => $tomorrow,
        'appointment_time' => '12:00:00',
    ]);

    $response->assertSessionHasErrors('address');
});

it('rejects booking if gender is missing for new patient', function () {
    $tomorrow = now()->addDay()->toDateString();

    $response = $this->post('/book/dr-test', [
        'phone' => '01011223344',
        'name' => 'أحمد حسن',
        'address' => 'الجيزة',
        'gender' => '',
        'appointment_date' => $tomorrow,
        'appointment_time' => '12:00:00',
    ]);

    $response->assertSessionHasErrors('gender');
});

it('prevents duplicate appointment on same day for same patient', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01055667788',
    ]);

    $tomorrow = now()->addDay()->toDateString();

    // First booking
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patient->id,
        'branch_id' => $this->branch->id,
        'appointment_date' => $tomorrow,
        'appointment_time' => '09:00:00',
        'status' => 'scheduled',
        'booking_source' => 'online',
    ]);

    // Second attempt same day
    $response = $this->post('/book/dr-test', [
        'phone' => '01055667788',
        'appointment_date' => $tomorrow,
        'appointment_time' => '10:00:00',
    ]);

    $response->assertSessionHasErrors('appointment_date');
});

it('creates a doctor notification after successful booking', function () {
    $tomorrow = now()->addDay()->toDateString();

    $this->post('/book/dr-test', [
        'phone' => '01033445566',
        'name' => 'علي حسن',
        'address' => 'الأسكندرية',
        'gender' => 'male',
        'appointment_date' => $tomorrow,
        'appointment_time' => '14:00:00',
    ]);

    $this->assertDatabaseHas('doctor_notifications', [
        'doctor_id' => $this->doctor->id,
        'type' => 'new_online_booking',
        'title' => 'حجز إلكتروني جديد',
    ]);
});

it('shows the confirmation page with valid token', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'patient_id' => $patient->id,
    ]);

    $response = $this->get(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $appointment->id,
        'token' => $appointment->share_token,
    ]));

    $response->assertStatus(200);
    $response->assertViewIs('public.booking.confirm');
});

it('returns 404/403 for confirmation page with invalid details/token', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'patient_id' => $patient->id,
    ]);

    // Invalid token
    $this->get(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $appointment->id,
        'token' => 'invalid-token',
    ]))->assertStatus(403);

    // Invalid doctor slug
    $this->get(route('public.booking.confirm', [
        'doctor_slug' => 'other-doctor',
        'appointment' => $appointment->id,
        'token' => $appointment->share_token,
    ]))->assertStatus(404);
});

it('shows multiple active branches and resolves active default branch when no branch_id is passed', function () {
    $anotherActiveBranch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'فرع الجيزة',
        'is_active' => true,
        'is_default' => false,
    ]);

    $inactiveBranch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'فرع التجمع (غير نشط)',
        'is_active' => false,
        'is_default' => false,
    ]);

    $response = $this->get('/book/dr-test');

    $response->assertStatus(200);
    $response->assertViewIs('public.booking.show');
    $response->assertViewHas('doctor');
    $response->assertViewHas('branch', function ($branch) {
        return $branch->id === $this->branch->id;
    }); // default active branch
    $response->assertViewHas('branches', function ($branches) use ($anotherActiveBranch) {
        return $branches->count() === 2
            && $branches->pluck('id')->contains($this->branch->id)
            && $branches->pluck('id')->contains($anotherActiveBranch->id);
    });
});

it('protects check-active endpoint and masks patient names', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01055667788',
        'name' => 'أحمد محمد علي',
    ]);

    $tomorrow = now()->addDay()->toDateString();

    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patient->id,
        'branch_id' => $this->branch->id,
        'appointment_date' => $tomorrow,
        'appointment_time' => '09:00:00',
        'status' => 'scheduled',
    ]);

    $response = $this->getJson(route('public.booking.check-active', [
        'doctor_slug' => 'dr-test',
        'phone' => '01055667788',
        'appointment_date' => $tomorrow,
    ]));

    $response->assertStatus(200);
    $response->assertJson([
        'has_active' => true,
    ]);

    $this->assertEquals('أ**د م**د ع*ي', $response->json('appointment.patient_name_masked'));
    $response->assertJsonMissing(['patient_name' => 'أحمد محمد علي']);
});

it('enforces idempotency key to prevent duplicate booking submissions', function () {
    $tomorrow = now()->addDay()->toDateString();
    $idempotencyKey = Str::uuid()->toString();

    $payload = [
        'phone' => '01011223344',
        'name' => 'كامل ياسين',
        'address' => 'القاهرة',
        'gender' => 'male',
        'appointment_date' => $tomorrow,
        'appointment_time' => '10:00:00',
        'idempotency_key' => $idempotencyKey,
    ];

    // First request
    $response1 = $this->post('/book/dr-test', $payload);
    $appointment1 = Appointment::latest()->first();

    $response1->assertRedirect(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $appointment1->id,
        'token' => $appointment1->share_token,
    ]));

    // Second request with same idempotency key
    $response2 = $this->post('/book/dr-test', $payload);

    $response2->assertRedirect(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $appointment1->id,
        'token' => $appointment1->share_token,
    ]));

    // Verify only one appointment exists in the DB
    $this->assertEquals(1, Appointment::where('doctor_id', $this->doctor->id)->count());
});

it('allows public cancellation with a valid share token', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patient->id,
        'branch_id' => $this->branch->id,
        'status' => 'scheduled',
    ]);

    $response = $this->postJson(route('public.booking.cancel', [
        'doctor_slug' => 'dr-test',
        'appointment' => $appointment->id,
        'token' => $appointment->share_token,
    ]));

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
    ]);

    $this->assertEquals('cancelled', $appointment->fresh()->status);
});

it('allows public rescheduling of an active booking', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01055667788',
    ]);

    $tomorrow = now()->addDay()->toDateString();
    $dayAfter = now()->addDays(2)->toDateString();

    $oldAppointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patient->id,
        'branch_id' => $this->branch->id,
        'appointment_date' => $tomorrow,
        'appointment_time' => '09:00:00',
        'status' => 'scheduled',
    ]);

    $response = $this->post('/book/dr-test', [
        'phone' => '01055667788',
        'appointment_date' => $dayAfter,
        'appointment_time' => '10:00:00',
        'reschedule_appointment_id' => $oldAppointment->id,
        'reschedule_token' => $oldAppointment->share_token,
    ]);

    $newAppointment = Appointment::orderBy('id', 'desc')->first();
    $response->assertRedirect(route('public.booking.confirm', [
        'doctor_slug' => $this->doctor->booking_slug,
        'appointment' => $newAppointment->id,
        'token' => $newAppointment->share_token,
    ]));

    $this->assertEquals('rescheduled', $oldAppointment->fresh()->status);
    $this->assertDatabaseHas('appointments', [
        'id' => $newAppointment->id,
        'appointment_date' => $dayAfter.' 00:00:00',
        'appointment_time' => '10:00:00',
        'rescheduled_from' => $oldAppointment->id,
        'status' => 'scheduled',
    ]);
});
