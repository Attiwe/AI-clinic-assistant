<?php

use App\Enums\ApprovalStatus;
use App\Mail\DoctorApprovedMail;
use App\Mail\DoctorRejectedMail;
use App\Models\Admin;
use App\Models\Doctor;
use App\Notifications\NewDoctorRegistrationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);
});

it('creates a pending doctor upon registration and dispatches notifications', function () {
    Notification::fake();

    $this->post(route('register'), [
        'name' => 'د. محمد علي',
        'email' => 'doctor@test.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'phone' => '01012345678',
        'clinic_name' => 'عيادة الاختبار',
        'clinic_address' => 'عنوان العيادة بالتفصيل',
        'specialty' => 'cardiology',
    ])->assertRedirect(route('approval.pending'));

    $doctor = Doctor::where('email', 'doctor@test.com')->first();
    expect($doctor)->not->toBeNull();
    expect($doctor->approval_status)->toBe(ApprovalStatus::Pending);
    expect($doctor->is_active)->toBeFalse();

    Notification::assertSentTo(
        $this->admin,
        NewDoctorRegistrationNotification::class,
        function ($notification) use ($doctor) {
            return $notification->doctor->id === $doctor->id;
        }
    );
});

it('prevents pending doctor from accessing dashboard and logs them out', function () {
    $pendingDoctor = Doctor::factory()->pending()->create();

    $this->actingAs($pendingDoctor)
        ->get(route('dashboard'))
        ->assertRedirect(route('approval.pending'));

    $this->assertGuest();
});

it('prevents pending doctor from logging in', function () {
    $pendingDoctor = Doctor::factory()->pending()->create([
        'password' => bcrypt('password'),
    ]);

    $this->post(route('login'), [
        'email' => $pendingDoctor->email,
        'password' => 'password',
    ])->assertRedirect(route('approval.pending'));

    $this->assertGuest();
});

it('allows admin to approve a doctor, updates status and sends email', function () {
    Mail::fake();

    $pendingDoctor = Doctor::factory()->pending()->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.approve', $pendingDoctor))
        ->assertRedirect();

    $pendingDoctor = $pendingDoctor->fresh();
    expect($pendingDoctor->approval_status)->toBe(ApprovalStatus::Approved);
    expect($pendingDoctor->approved_at)->not->toBeNull();
    expect($pendingDoctor->is_active)->toBeTrue();

    Mail::assertQueued(DoctorApprovedMail::class, function ($mail) use ($pendingDoctor) {
        return $mail->hasTo($pendingDoctor->email) && $mail->doctor->id === $pendingDoctor->id;
    });
});

it('allows admin to reject a doctor, updates status and sends email with reason', function () {
    Mail::fake();

    $pendingDoctor = Doctor::factory()->pending()->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.doctors.reject', $pendingDoctor), [
            'rejection_reason' => 'المستندات غير مكتملة',
        ])
        ->assertRedirect();

    $pendingDoctor = $pendingDoctor->fresh();
    expect($pendingDoctor->approval_status)->toBe(ApprovalStatus::Rejected);
    expect($pendingDoctor->rejected_at)->not->toBeNull();
    expect($pendingDoctor->rejection_reason)->toBe('المستندات غير مكتملة');
    expect($pendingDoctor->is_active)->toBeFalse();

    Mail::assertQueued(DoctorRejectedMail::class, function ($mail) use ($pendingDoctor) {
        return $mail->hasTo($pendingDoctor->email) &&
            $mail->doctor->id === $pendingDoctor->id &&
            $mail->reason === 'المستندات غير مكتملة';
    });
});

it('prevents rejected doctor from logging in and displays correct error', function () {
    $rejectedDoctor = Doctor::factory()->rejected()->create([
        'password' => bcrypt('password'),
    ]);

    $this->post(route('login'), [
        'email' => $rejectedDoctor->email,
        'password' => 'password',
    ])->assertSessionHasErrors(['email']);

    $this->assertGuest();
});

it('allows approved doctors to log in and access dashboard', function () {
    $approvedDoctor = Doctor::factory()->create([
        'password' => bcrypt('password'),
    ]);

    $this->post(route('login'), [
        'email' => $approvedDoctor->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->actingAs($approvedDoctor)
        ->get(route('dashboard'))
        ->assertSuccessful();
});
