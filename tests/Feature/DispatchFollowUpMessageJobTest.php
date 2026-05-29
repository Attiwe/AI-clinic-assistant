<?php

use App\Jobs\DispatchFollowUpMessageJob;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\WhatsappQuota;
use App\Services\WhatsApp\FollowUpMessageBuilder;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'whatsapp_phone_number_id' => 'test_phone_id',
        'whatsapp_access_token' => 'test_access_token',
    ]);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'status' => 'completed',
    ]);
});

it('builds a follow-up message with next appointment date', function () {
    $nextAppointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->addDays(7)->toDateString(),
        'appointment_time' => '10:30:00',
        'status' => 'scheduled',
    ]);

    $message = FollowUpMessageBuilder::buildMessage(
        $this->patient,
        $this->doctor,
        $nextAppointment
    );

    expect($message)
        ->toContain($this->patient->name)
        ->toContain($this->doctor->clinic_name)
        ->toContain($this->doctor->name)
        ->toContain('ميعاد إعادة الكشف القادم')
        ->toContain('10:30 AM');
});

it('builds a follow-up message without appointment prompting to book', function () {
    $message = FollowUpMessageBuilder::buildMessage(
        $this->patient,
        $this->doctor,
        null
    );

    expect($message)
        ->toContain($this->patient->name)
        ->toContain('مفيش ميعاد إعادة كشف')
        ->toContain('احجز');
});

it('finds the next upcoming appointment for a patient', function () {
    // Create a past appointment (should not be found)
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->subDay()->toDateString(),
        'status' => 'completed',
    ]);

    // Create a future scheduled appointment
    $futureAppointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => now()->addDays(5)->toDateString(),
        'appointment_time' => '14:00:00',
        'status' => 'scheduled',
    ]);

    $found = FollowUpMessageBuilder::findNextAppointment(
        $this->patient->id,
        $this->doctor->id
    );

    expect($found)->not->toBeNull()
        ->and($found->id)->toBe($futureAppointment->id);
});

it('returns null when no upcoming appointment exists', function () {
    $found = FollowUpMessageBuilder::findNextAppointment(
        $this->patient->id,
        $this->doctor->id
    );

    expect($found)->toBeNull();
});

it('skips follow-up when quota is exhausted', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 1000,
    ]);

    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'status' => 'pending',
        'scheduled_at' => now()->subHour(),
    ]);

    $quotaService = app(WhatsAppQuotaService::class);
    $job = new DispatchFollowUpMessageJob($followUp);
    $job->handle($quotaService);

    $followUp->refresh();

    expect($followUp->status)->toBe('missed')
        ->and($followUp->message_sent)->toContain('حصة الرسائل المجانية');
});

it('skips follow-up for inactive doctor', function () {
    $this->doctor->update(['is_active' => false]);

    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'status' => 'pending',
    ]);

    $quotaService = app(WhatsAppQuotaService::class);
    $job = new DispatchFollowUpMessageJob($followUp);
    $job->handle($quotaService);

    $followUp->refresh();

    // Should remain pending (not processed)
    expect($followUp->status)->toBe('pending');
});

it('skips non-pending follow-ups', function () {
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'status' => 'sent',
    ]);

    $quotaService = app(WhatsAppQuotaService::class);
    $job = new DispatchFollowUpMessageJob($followUp);
    $job->handle($quotaService);

    $followUp->refresh();

    expect($followUp->status)->toBe('sent');
});
