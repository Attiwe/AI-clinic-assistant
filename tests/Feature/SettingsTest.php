<?php

use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
});

it('can view settings edit form', function () {
    $this->get(route('settings.edit'))
        ->assertSuccessful()
        ->assertSee('appointment_duration_minutes');
});

it('can update doctor appointment duration setting', function () {
    $this->put(route('settings.update'), [
        'clinic_name' => 'عيادة الشفاء',
        'clinic_address' => 'العنوان الجديد',
        'phone' => '01012345678',
        'doctor_phone' => '01098765432',
        'reminder_minutes_before' => 60,
        'appointment_duration_minutes' => 35,
    ])->assertRedirect();

    $this->doctor->refresh();

    expect($this->doctor->clinic_name)->toBe('عيادة الشفاء')
        ->and($this->doctor->appointment_duration_minutes)->toBe(35);
});

it('can update online booking settings and working hours text', function () {
    $this->put(route('settings.update'), [
        'clinic_name' => 'عيادة الشفاء',
        'clinic_address' => 'العنوان الجديد',
        'phone' => '01012345678',
        'reminder_minutes_before' => 60,
        'appointment_duration_minutes' => 30,
        'online_booking_enabled' => '0',
        'clinic_working_hours_text' => 'العيادة تفتح من 12 إلى 9',
    ])->assertRedirect();

    $this->doctor->refresh();

    expect($this->doctor->online_booking_enabled)->toBeFalse()
        ->and($this->doctor->clinic_working_hours_text)->toBe('العيادة تفتح من 12 إلى 9');
});

it('validates appointment duration range', function () {
    // Test too small duration (min is 5)
    $this->put(route('settings.update'), [
        'clinic_name' => 'عيادة الشفاء',
        'phone' => '01012345678',
        'reminder_minutes_before' => 60,
        'appointment_duration_minutes' => 4, // invalid
    ])->assertSessionHasErrors('appointment_duration_minutes');

    // Test too large duration (max is 120)
    $this->put(route('settings.update'), [
        'clinic_name' => 'عيادة الشفاء',
        'phone' => '01012345678',
        'reminder_minutes_before' => 60,
        'appointment_duration_minutes' => 121, // invalid
    ])->assertSessionHasErrors('appointment_duration_minutes');
});

it('can view settings password edit form', function () {
    $this->get(route('settings.password.edit'))
        ->assertSuccessful()
        ->assertSee('تغيير كلمة المرور الخاصة بحسابك')
        ->assertSee($this->doctor->email);
});

it('cannot update password with incorrect current password', function () {
    $this->put(route('settings.password.update'), [
        'current_password' => 'wrong-password',
        'password' => 'new-password123',
        'password_confirmation' => 'new-password123',
    ])->assertSessionHasErrors('current_password');
});

it('cannot update password if confirmation does not match', function () {
    $this->put(route('settings.password.update'), [
        'current_password' => 'password',
        'password' => 'new-password123',
        'password_confirmation' => 'different-password',
    ])->assertSessionHasErrors('password');
});

it('can successfully update doctor password', function () {
    $this->put(route('settings.password.update'), [
        'current_password' => 'password',
        'password' => 'new-password123',
        'password_confirmation' => 'new-password123',
    ])->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->doctor->refresh();

    expect(Hash::check('new-password123', $this->doctor->password))->toBeTrue();
});
