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
        'subscription_ends_at' => now()->subDays(6),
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
        'subscription_ends_at' => now()->addDays(7),
    ]);

    expect($doctor->trialDaysRemaining())->toBeGreaterThanOrEqual(6);
    expect($doctor->isOnTrial())->toBeTrue();
});

it('shows pharmacy links and stats when pharmacy feature is enabled', function () {
    $doctor = Doctor::factory()->create([
        'pharmacy_enabled' => true,
    ]);

    $response = $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertSuccessful();

    $response->assertSee('الصيدليات المرتبطة');
    $response->assertSee('أدوية العيادة');
    $response->assertSee('مبيعات العيادة');
    $response->assertSee('مبيعات اليوم');
    $response->assertSee('أدوية منخفضة المخزون');
});

it('hides pharmacy links and stats when pharmacy feature is disabled', function () {
    $doctor = Doctor::factory()->create([
        'pharmacy_enabled' => false,
    ]);

    $response = $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertSuccessful();

    $response->assertDontSee('الصيدليات المرتبطة');
    $response->assertDontSee('أدوية العيادة');
    $response->assertDontSee('مبيعات العيادة');
    $response->assertDontSee('مبيعات اليوم');
    $response->assertDontSee('أدوية منخفضة المخزون');
});
