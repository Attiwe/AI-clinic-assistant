<?php

use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows subscription page for authenticated user', function () {
    $doctor = Doctor::factory()->create();
    $this->actingAs($doctor)
        ->get(route('subscription.index'))
        ->assertSuccessful();
});

it('redirects to subscription when trial expired', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'created_at' => now()->subDays(20),
    ]);

    $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertRedirect(route('subscription.index'));
});

it('allows access for active subscription', function () {
    $doctor = Doctor::factory()->create();

    $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertSuccessful();
});

it('prevents access to dashboard for unauthenticated users', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('shows trial days remaining', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'created_at' => now()->subDays(7),
    ]);

    expect($doctor->trialDaysRemaining())->toBeGreaterThanOrEqual(6);
    expect($doctor->isOnTrial())->toBeTrue();
});
