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
