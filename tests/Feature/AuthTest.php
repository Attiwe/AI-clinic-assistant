<?php

use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
    ]);
});

it('shows login page', function () {
    $this->get(route('login'))->assertSuccessful();
});

it('shows register page', function () {
    $this->get(route('register'))->assertSuccessful();
});

it('authenticates a doctor with valid credentials', function () {
    $this->post(route('login'), [
        'email' => $this->doctor->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));
});

it('rejects invalid credentials', function () {
    $this->post(route('login'), [
        'email' => $this->doctor->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors();
});

it('registers a new doctor with trial subscription', function () {
    $this->post(route('register'), [
        'name' => 'د. محمد علي',
        'email' => 'doctor@test.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'phone' => '01012345678',
        'clinic_name' => 'عيادة الاختبار',
        'specialty' => 'قلب',
    ])->assertRedirect(route('dashboard'));

    $doctor = Doctor::where('email', 'doctor@test.com')->first();

    expect($doctor)->not->toBeNull();
    expect($doctor->subscription_plan)->toBe('trial');
    expect($doctor->subscription_ends_at->isFuture())->toBeTrue();
});

it('redirects authenticated user to dashboard', function () {
    $this->actingAs($this->doctor)
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

it('logs out authenticated doctor', function () {
    $this->actingAs($this->doctor)
        ->post(route('logout'))
        ->assertRedirect('/');
});
