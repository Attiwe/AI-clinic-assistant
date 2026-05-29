<?php

use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\WhatsappQuota;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->service = new WhatsAppQuotaService;
});

it('creates a quota record for the current month when none exists', function () {
    $quota = $this->service->getQuotaForCurrentMonth($this->doctor);

    expect($quota)->toBeInstanceOf(WhatsappQuota::class)
        ->and($quota->doctor_id)->toBe($this->doctor->id)
        ->and($quota->year)->toBe(now()->year)
        ->and($quota->month)->toBe(now()->month)
        ->and($quota->messages_sent)->toBe(0)
        ->and($quota->monthly_limit)->toBe(1000);
});

it('returns existing quota record for the current month', function () {
    $existingQuota = WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 42,
    ]);

    $quota = $this->service->getQuotaForCurrentMonth($this->doctor);

    expect($quota->id)->toBe($existingQuota->id)
        ->and($quota->messages_sent)->toBe(42);
});

it('allows sending when under quota limit', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 500,
    ]);

    expect($this->service->canSendMessage($this->doctor))->toBeTrue();
});

it('blocks sending when quota is exhausted', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 1000,
    ]);

    expect($this->service->canSendMessage($this->doctor))->toBeFalse();
});

it('increments the message counter on recordMessageSent', function () {
    $this->service->recordMessageSent($this->doctor);

    $quota = $this->service->getQuotaForCurrentMonth($this->doctor);

    expect($quota->messages_sent)->toBe(1);

    $this->service->recordMessageSent($this->doctor);
    $quota->refresh();

    expect($quota->messages_sent)->toBe(2);
});

it('sends a warning notification when reaching 900 messages', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 899,
    ]);

    $this->service->recordMessageSent($this->doctor);

    $notification = DoctorNotification::where('doctor_id', $this->doctor->id)
        ->where('type', 'whatsapp_quota_warning')
        ->first();

    expect($notification)->not->toBeNull()
        ->and($notification->priority)->toBe('high');
});

it('does not send duplicate warning notifications', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 910,
        'warning_sent' => true,
    ]);

    $this->service->recordMessageSent($this->doctor);

    $count = DoctorNotification::where('doctor_id', $this->doctor->id)
        ->where('type', 'whatsapp_quota_warning')
        ->count();

    expect($count)->toBe(0);
});

it('sends a critical notification when reaching the limit', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 999,
        'warning_sent' => true,
    ]);

    $this->service->recordMessageSent($this->doctor);

    $notification = DoctorNotification::where('doctor_id', $this->doctor->id)
        ->where('type', 'whatsapp_quota_exhausted')
        ->first();

    expect($notification)->not->toBeNull()
        ->and($notification->priority)->toBe('critical');
});

it('returns correct usage stats', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 750,
    ]);

    $stats = $this->service->getUsageStats($this->doctor);

    expect($stats['messages_sent'])->toBe(750)
        ->and($stats['monthly_limit'])->toBe(1000)
        ->and($stats['remaining'])->toBe(250)
        ->and($stats['usage_percentage'])->toBe(75.0)
        ->and($stats['is_near_limit'])->toBeFalse()
        ->and($stats['is_exhausted'])->toBeFalse();
});

it('correctly identifies near-limit state', function () {
    WhatsappQuota::create([
        'doctor_id' => $this->doctor->id,
        'year' => now()->year,
        'month' => now()->month,
        'messages_sent' => 950,
    ]);

    $stats = $this->service->getUsageStats($this->doctor);

    expect($stats['is_near_limit'])->toBeTrue()
        ->and($stats['remaining'])->toBe(50);
});
