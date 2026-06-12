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
