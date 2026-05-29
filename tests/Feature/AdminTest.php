<?php

use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Pharmacy;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;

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

    $response->assertSee('تحليلات شبكة الصيدليات وتدفق الروشتات');
    $response->assertSee('إجمالي الصيدليات');
    $response->assertSee('الروابط النشطة');
    $response->assertSee('الروشتات المرسلة');
    $response->assertSee('معدل الصرف الفعلي');
    $response->assertSee('أكثر الصيدليات نشاطاً في المنصة');
});
