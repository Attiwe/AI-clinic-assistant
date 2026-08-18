<?php

use App\Enums\DoseStatus;
use App\Jobs\SendMedicationReminderWhatsAppJob;
use App\Models\Doctor;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Models\PatientNotificationPreference;
use App\Models\WhatsappQuota;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'whatsapp_phone_number_id' => '123456789',
        'whatsapp_access_token' => 'test_token',
        'is_active' => true,
    ]);
    $this->patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'phone' => '01012345678',
    ]);
    $this->quotaService = app(WhatsAppQuotaService::class);
});

it('does not dispatch WhatsApp reminder when feature flag is disabled', function () {
    Config::set('medication.whatsapp_reminders_enabled', false);

    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'wa_test_1',
    ]);

    PatientNotificationPreference::create([
        'patient_id' => $this->patient->id,
        'whatsapp_reminders_enabled' => true,
    ]);

    $job = new SendMedicationReminderWhatsAppJob($dose);
    $job->handle($this->quotaService);

    // No quota incremented because feature flag was false
    $quota = WhatsappQuota::where('doctor_id', $this->doctor->id)->first();
    expect($quota)->toBeNull();
});

it('does not send WhatsApp reminder when patient has opted out', function () {
    Config::set('medication.whatsapp_reminders_enabled', true);

    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'wa_test_2',
    ]);

    PatientNotificationPreference::create([
        'patient_id' => $this->patient->id,
        'whatsapp_reminders_enabled' => false, // Patient opted out
    ]);

    $job = new SendMedicationReminderWhatsAppJob($dose);
    $job->handle($this->quotaService);

    $quota = WhatsappQuota::where('doctor_id', $this->doctor->id)->first();
    expect($quota)->toBeNull();
});

it('skips WhatsApp sending and logs warning when doctor quota is exhausted', function () {
    Config::set('medication.whatsapp_reminders_enabled', true);

    // Exhaust quota
    $quota = $this->quotaService->getQuotaForCurrentMonth($this->doctor);
    $quota->update(['messages_sent' => $quota->monthly_limit]);

    $schedule = MedicationSchedule::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $dose = MedicationDoseLog::create([
        'medication_schedule_id' => $schedule->id,
        'scheduled_at' => now(),
        'status' => DoseStatus::Pending,
        'unique_key' => 'wa_test_quota_ex',
    ]);

    PatientNotificationPreference::create([
        'patient_id' => $this->patient->id,
        'whatsapp_reminders_enabled' => true,
    ]);

    $job = new SendMedicationReminderWhatsAppJob($dose);
    $job->handle($this->quotaService);

    // Messages sent count remains at monthly limit without throwing exception
    $quota->refresh();
    expect($quota->messages_sent)->toBe($quota->monthly_limit);
});
