<?php

use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Pharmacy;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);
});

it('prevents non-admins from accessing the admin dashboard', function () {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'));
});

it('allows admin to access the admin dashboard', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertSee('نظرة عامة على المنصة');
});

it('allows admin to list doctors', function () {
    $doctor = Doctor::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.doctors.index'))
        ->assertSuccessful()
        ->assertSee($doctor->name);
});

it('allows admin to change doctor plan to clinic', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'subscription_ends_at' => null,
    ]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.update-plan', $doctor), [
            'plan' => 'clinic',
        ])
        ->assertRedirect();

    $doctor = $doctor->fresh();
    expect($doctor->subscription_plan)->toBe('clinic');
    expect($doctor->subscription_ends_at)->not->toBeNull();
});

it('allows admin to change doctor plan and set custom end date', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'subscription_ends_at' => null,
    ]);

    $customDate = '2026-12-31';

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.update-plan', $doctor), [
            'plan' => 'pro',
            'subscription_ends_at' => $customDate,
        ])
        ->assertRedirect();

    $doctor = $doctor->fresh();
    expect($doctor->subscription_plan)->toBe('pro');
    expect($doctor->subscription_ends_at->format('Y-m-d'))->toBe($customDate);
});

it('calculates and shows pharmacy integrations and network analytics on the dashboard', function () {
    $doctor = Doctor::factory()->create([
        'default_pharmacy_ids' => [999, 888],
    ]);

    $pharmacy = Pharmacy::factory()->create(['id' => 999]);
    $pharmacy2 = Pharmacy::factory()->create(['id' => 888]);

    $patient = Patient::factory()->create(['doctor_id' => $doctor->id]);
    $appointment = Appointment::factory()->create([
        'doctor_id' => $doctor->id,
        'patient_id' => $patient->id,
    ]);

    $prescription = Prescription::create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'medication_name' => 'Adol',
        'dosage' => '500mg',
        'frequency' => 'Three times daily',
        'prescription_date' => now(),
    ]);

    $prescription->pharmacies()->attach(999, ['status' => 'sent']);
    $prescription->pharmacies()->attach(888, ['status' => 'completed']);

    $response = $this->actingAs($this->admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertSuccessful();

    $response->assertSee('شبكة الصيدليات والروشتات');
    $response->assertSee('إجمالي الصيدليات');
    $response->assertSee('الروابط النشطة');
    $response->assertSee('روشتات مرسلة');
    $response->assertSee('نسبة الصرف');
    $response->assertSee('أكثر الصيدليات نشاطاً');
});

it('allows admin to search doctors and paginates by 8', function () {
    // Create 9 doctors
    Doctor::factory()->count(9)->create();

    $specialDoctor = Doctor::factory()->create([
        'name' => 'XYZUniqueDoctor',
        'clinic_name' => 'عيادة التميز',
    ]);

    $this->actingAs($this->admin, 'admin');

    // 1. Verify pagination of 8
    $response = $this->get(route('admin.doctors.index'));
    $response->assertSuccessful();
    $doctorsOnPage = $response->viewData('doctors');
    expect($doctorsOnPage->count())->toBe(8);

    // 2. Verify search works
    $searchResponse = $this->get(route('admin.doctors.index', ['search' => 'XYZUniqueDoctor']));
    $searchResponse->assertSuccessful();
    $searchResponse->assertSee('XYZUniqueDoctor');

    $searchDoctors = $searchResponse->viewData('doctors');
    expect($searchDoctors->count())->toBe(1);
});

it('allows admin to extend doctor trial duration', function () {
    $now = Carbon::parse('2026-06-12 12:00:00');
    Carbon::setTestNow($now);

    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'subscription_ends_at' => $now->copy()->addDays(5),
    ]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.extend-trial', $doctor), [
            'days' => 10,
        ])
        ->assertRedirect();

    $doctor = $doctor->fresh();
    expect($doctor->subscription_ends_at->format('Y-m-d H:i:s'))->toBe('2026-06-27 12:00:00');

    Carbon::setTestNow();
});

it('allows admin to soft delete a doctor and view them in trash tab', function () {
    $doctor = Doctor::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->from(route('admin.doctors.index'))
        ->delete(route('admin.doctors.destroy', $doctor))
        ->assertRedirect(route('admin.doctors.index'));

    $doctor->refresh();
    expect($doctor->trashed())->toBeTrue();

    // Verify it is NOT shown on the default list
    $response = $this->actingAs($this->admin, 'admin')
        ->get(route('admin.doctors.index'));
    $response->assertSuccessful();
    expect($response->viewData('doctors')->pluck('id'))->not->toContain($doctor->id);

    // Verify it IS shown on the trash tab
    $trashResponse = $this->actingAs($this->admin, 'admin')
        ->get(route('admin.doctors.index', ['filter' => 'deleted']));
    $trashResponse->assertSuccessful();
    expect($trashResponse->viewData('doctors')->pluck('id'))->toContain($doctor->id);
});

it('allows admin to restore a soft-deleted doctor', function () {
    $doctor = Doctor::factory()->create();
    $doctor->delete();
    expect($doctor->trashed())->toBeTrue();

    $this->actingAs($this->admin, 'admin')
        ->from(route('admin.doctors.index'))
        ->post(route('admin.doctors.restore', $doctor->id))
        ->assertRedirect(route('admin.doctors.index', ['filter' => 'deleted']));

    $doctor->refresh();
    expect($doctor->trashed())->toBeFalse();
});

it('allows admin to force delete a soft-deleted doctor', function () {
    $doctor = Doctor::factory()->create();
    $doctor->delete();
    expect($doctor->trashed())->toBeTrue();

    $this->actingAs($this->admin, 'admin')
        ->from(route('admin.doctors.index', ['filter' => 'deleted']))
        ->delete(route('admin.doctors.force-delete', $doctor->id))
        ->assertRedirect(route('admin.doctors.index', ['filter' => 'deleted']));

    // Verify record is completely gone
    expect(Doctor::withTrashed()->find($doctor->id))->toBeNull();
});

it('prevents non-admins from deleting, restoring, or force-deleting a doctor', function () {
    $doctor = Doctor::factory()->create();

    // 1. Delete
    $this->delete(route('admin.doctors.destroy', $doctor))
        ->assertRedirect(route('admin.login'));
    expect($doctor->fresh()->trashed())->toBeFalse();

    // 2. Restore
    $doctor->delete();
    $this->post(route('admin.doctors.restore', $doctor->id))
        ->assertRedirect(route('admin.login'));
    expect($doctor->fresh()->trashed())->toBeTrue();

    // 3. Force delete
    $this->delete(route('admin.doctors.force-delete', $doctor->id))
        ->assertRedirect(route('admin.login'));
    expect(Doctor::withTrashed()->find($doctor->id))->not->toBeNull();
});
