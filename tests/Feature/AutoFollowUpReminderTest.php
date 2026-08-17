<?php

use App\Enums\ApprovalStatus;
use App\Jobs\ScanAndSendAutoFollowUpRemindersJob;
use App\Models\Appointment;
use App\Models\AutoFollowUpReminder;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientCondition;
use App\Models\PatientPortalMessage;
use App\Models\WhatsappMessage;
use App\Models\WhatsappQuota;
use App\Services\PatientPortalTokenService;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    Http::fake([
        '*' => Http::response(['messaging_product' => 'whatsapp', 'contacts' => [], 'messages' => [['id' => 'wamid.test_123']]], 200),
    ]);

    $this->doctor = Doctor::factory()->create([
        'is_active' => true,
        'approval_status' => ApprovalStatus::Approved,
        'subscription_plan' => 'pro',
        'subscription_ends_at' => now()->addMonth(),
        'whatsapp_phone_number_id' => 'test_phone_id',
        'whatsapp_access_token' => 'test_access_token',
    ]);
});

it('sends reminder via portal and whatsapp to patient needing follow-up without upcoming appointment', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'is_flagged' => false,
        'last_visit_date' => now()->subDays(40),
    ]);

    // Add a past completed appointment
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patient->id,
        'appointment_date' => now()->subDays(40)->toDateString(),
        'status' => 'completed',
    ]);

    $job = new ScanAndSendAutoFollowUpRemindersJob;
    $job->handle(app(WhatsAppQuotaService::class), app(PatientPortalTokenService::class));

    // Verify PatientPortalMessage was created
    expect(PatientPortalMessage::where('patient_id', $patient->id)->count())->toBe(1);

    $portalMsg = PatientPortalMessage::where('patient_id', $patient->id)->first();
    expect($portalMsg->source)->toBe('auto_followup')
        ->and($portalMsg->doctor_id)->toBe($this->doctor->id)
        ->and($portalMsg->message)->toContain($patient->name);

    // Verify WhatsApp message was logged
    expect(WhatsappMessage::where('patient_id', $patient->id)->count())->toBe(1);

    // Verify AutoFollowUpReminder was tracked
    expect(AutoFollowUpReminder::where('patient_id', $patient->id)->count())->toBe(1);

    $reminder = AutoFollowUpReminder::where('patient_id', $patient->id)->first();
    expect($reminder->whatsapp_sent)->toBeTrue()
        ->and($reminder->portal_message_id)->toBe($portalMsg->id)
        ->and($reminder->trigger_reason)->toBe('inactive_30_days')
        ->and($reminder->next_eligible_at)->not->toBeNull();
});

it('skips patient who already has an upcoming scheduled or confirmed appointment', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'is_flagged' => false,
        'last_visit_date' => now()->subDays(40),
    ]);

    // Create an upcoming appointment
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $patient->id,
        'appointment_date' => now()->addDays(3)->toDateString(),
        'status' => 'scheduled',
    ]);

    $job = new ScanAndSendAutoFollowUpRemindersJob;
    $job->handle(app(WhatsAppQuotaService::class), app(PatientPortalTokenService::class));

    expect(PatientPortalMessage::where('patient_id', $patient->id)->count())->toBe(0)
        ->and(AutoFollowUpReminder::where('patient_id', $patient->id)->count())->toBe(0);
});

it('skips patient within cooldown period and sends after cooldown expires', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'is_flagged' => true,
    ]);

    // Create existing reminder within cooldown
    AutoFollowUpReminder::create([
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'trigger_reason' => 'flagged_patient',
        'whatsapp_sent' => true,
        'next_eligible_at' => now()->addDays(10),
        'created_at' => now()->subDays(4),
    ]);

    $job = new ScanAndSendAutoFollowUpRemindersJob;
    $job->handle(app(WhatsAppQuotaService::class), app(PatientPortalTokenService::class));

    // No new reminder should be created
    expect(AutoFollowUpReminder::where('patient_id', $patient->id)->count())->toBe(1);

    // Expire cooldown
    AutoFollowUpReminder::where('patient_id', $patient->id)->update([
        'next_eligible_at' => now()->subDay(),
        'created_at' => now()->subDays(15),
    ]);

    $job->handle(app(WhatsAppQuotaService::class), app(PatientPortalTokenService::class));

    // A second reminder should now be created
    expect(AutoFollowUpReminder::where('patient_id', $patient->id)->count())->toBe(2);
});

it('skips whatsapp sending when quota is exhausted but creates portal message', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 1000,
    ]);

    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'is_flagged' => true,
    ]);

    $job = new ScanAndSendAutoFollowUpRemindersJob;
    $job->handle(app(WhatsAppQuotaService::class), app(PatientPortalTokenService::class));

    // Portal message created
    expect(PatientPortalMessage::where('patient_id', $patient->id)->count())->toBe(1);

    // WhatsApp not sent due to quota
    expect(WhatsappMessage::where('patient_id', $patient->id)->count())->toBe(0);

    $reminder = AutoFollowUpReminder::where('patient_id', $patient->id)->first();
    expect($reminder->whatsapp_sent)->toBeFalse()
        ->and($reminder->portal_message_id)->not->toBeNull();
});

it('skips inactive doctors or doctors without active subscription', function () {
    $this->doctor->update(['is_active' => false]);

    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
        'is_flagged' => true,
    ]);

    $job = new ScanAndSendAutoFollowUpRemindersJob;
    $job->handle(app(WhatsAppQuotaService::class), app(PatientPortalTokenService::class));

    expect(AutoFollowUpReminder::where('patient_id', $patient->id)->count())->toBe(0)
        ->and(PatientPortalMessage::where('patient_id', $patient->id)->count())->toBe(0);
});

it('correctly identifies different trigger reasons on patient model', function () {
    // 1. Flagged patient
    $flaggedPatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_flagged' => true,
    ]);
    expect($flaggedPatient->determineFollowUpNeed())->toBe('flagged_patient');

    // 2. Missed appointments >= 3
    $missedPatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_flagged' => false,
    ]);
    Appointment::factory()->count(3)->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $missedPatient->id,
        'status' => 'missed',
    ]);
    expect($missedPatient->determineFollowUpNeed())->toBe('missed_appointments');

    // 3. Chronic disease
    $chronicPatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_flagged' => false,
    ]);
    PatientCondition::create([
        'patient_id' => $chronicPatient->id,
        'type' => 'chronic_disease',
        'value' => 'السكري',
    ]);
    expect($chronicPatient->determineFollowUpNeed())->toBe('chronic_conditions');

    // 4. Inactive > 30 days
    $inactivePatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_flagged' => false,
        'last_visit_date' => now()->subDays(35),
    ]);
    expect($inactivePatient->determineFollowUpNeed())->toBe('inactive_30_days');

    // 5. Patient with upcoming appointment returns null
    Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $inactivePatient->id,
        'appointment_date' => now()->addDays(2)->toDateString(),
        'status' => 'confirmed',
    ]);
    $inactivePatient->refresh();
    expect($inactivePatient->determineFollowUpNeed())->toBeNull();
});
