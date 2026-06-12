<?php

use App\Models\Admin;
use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);

    $this->doctor = Doctor::factory()->create([
        'pharmacy_enabled' => false,
    ]);
});

it('allows admin to toggle pharmacy access for doctor', function () {
    expect($this->doctor->pharmacy_enabled)->toBeFalse();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.toggle-pharmacy', $this->doctor))
        ->assertRedirect();

    expect($this->doctor->fresh()->pharmacy_enabled)->toBeTrue();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.toggle-pharmacy', $this->doctor))
        ->assertRedirect();

    expect($this->doctor->fresh()->pharmacy_enabled)->toBeFalse();
});

it('restricts doctor without pharmacy access from accessing clinic medicines routes', function () {
    $this->actingAs($this->doctor)
        ->get(route('clinic-medicines.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('error');
});

it('restricts doctor without pharmacy access from accessing clinic sales routes', function () {
    $this->actingAs($this->doctor)
        ->get(route('clinic-sales.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('error');
});

it('allows doctor with pharmacy access to access clinic medicines routes', function () {
    $this->doctor->update(['pharmacy_enabled' => true]);

    $this->actingAs($this->doctor)
        ->get(route('clinic-medicines.index'))
        ->assertSuccessful();
});

it('allows doctor with pharmacy access to access clinic sales routes', function () {
    $this->doctor->update(['pharmacy_enabled' => true]);

    $this->actingAs($this->doctor)
        ->get(route('clinic-sales.index'))
        ->assertSuccessful();
});

it('allows doctor to request pharmacy activation and shows request status', function () {
    expect($this->doctor->pharmacy_requested)->toBeFalse();

    $this->actingAs($this->doctor)
        ->post(route('dashboard.request-pharmacy'))
        ->assertRedirect();

    expect($this->doctor->fresh()->pharmacy_requested)->toBeTrue();
});

it('shows pharmacy request alert on super admin dashboard and doctor show page', function () {
    $this->doctor->update(['pharmacy_requested' => true]);

    // 1. Super Admin Dashboard has alert
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertSee("طلب تفعيل صيدلية العيادة للطبيب: {$this->doctor->name}");

    // 2. Doctor details page has requested tag
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.doctors.show', $this->doctor))
        ->assertSuccessful()
        ->assertSee('مطلوب التفعيل');
});

it('clears pharmacy request when super admin enables pharmacy', function () {
    $this->doctor->update(['pharmacy_requested' => true]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.toggle-pharmacy', $this->doctor))
        ->assertRedirect();

    $doctor = $this->doctor->fresh();
    expect($doctor->pharmacy_enabled)->toBeTrue();
    expect($doctor->pharmacy_requested)->toBeFalse();
});
