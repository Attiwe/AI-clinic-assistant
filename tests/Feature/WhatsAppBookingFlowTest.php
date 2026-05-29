<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\Patient;
use App\Services\WhatsApp\WhatsAppBookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'subscription_plan' => 'pro',
        'whatsapp_phone_number_id' => '123456789',
        'whatsapp_access_token' => 'mock_token',
        'doctor_phone' => '01000000000',
    ]);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    Http::fake([
        'graph.facebook.com/*' => Http::response([
            'messaging_product' => 'whatsapp',
            'contacts' => [['input' => '201000000000', 'wa_id' => '201000000000']],
            'messages' => [['id' => 'wamid.HBgL...']],
        ], 200),
    ]);
});

it('triggers booking flow and returns available slots', function () {
    $bookingService = app(WhatsAppBookingService::class);
    expect($bookingService->isBookingRequest('عاوز احجز ميعاد'))->toBeTrue();

    // Start booking flow
    $reply = $bookingService->startBookingFlow($this->doctor, $this->patient);

    expect($reply)->toContain('المواعيد المتاحة')
        ->and(Cache::has("booking:{$this->doctor->id}:{$this->patient->id}"))->toBeTrue();
});

it('processes selecting slot and moves to confirming state', function () {
    $bookingService = app(WhatsAppBookingService::class);

    // Seed booking session with slots
    $tomorrow = Carbon::now()->addDay()->toDateString();
    $slots = [
        $tomorrow => ['10:00:00', '11:00:00'],
    ];
    $flatSlots = [
        1 => ['date' => $tomorrow, 'time' => '10:00:00'],
        2 => ['date' => $tomorrow, 'time' => '11:00:00'],
    ];

    Cache::put("booking:{$this->doctor->id}:{$this->patient->id}", [
        'state' => 'selecting_slot',
        'slots' => $slots,
        'flat_slots' => $flatSlots,
    ], now()->addMinutes(10));

    $reply = $bookingService->handleBookingResponse($this->doctor, $this->patient, '1');

    expect($reply)->toContain('تأكيد الحجز')
        ->toContain('10:00')
        ->and(Cache::get("booking:{$this->doctor->id}:{$this->patient->id}")['state'])->toBe('confirming');
});

it('creates appointment, notification and sends whatsapp alert to doctor on confirmation', function () {
    $bookingService = app(WhatsAppBookingService::class);

    $tomorrow = Carbon::now()->addDay()->toDateString();
    Cache::put("booking:{$this->doctor->id}:{$this->patient->id}", [
        'state' => 'confirming',
        'selected_date' => $tomorrow,
        'selected_time' => '10:00:00',
    ], now()->addMinutes(10));

    $reply = $bookingService->handleBookingResponse($this->doctor, $this->patient, 'نعم');

    expect($reply)->toContain('تم الحجز بنجاح')
        ->and(Cache::has("booking:{$this->doctor->id}:{$this->patient->id}"))->toBeFalse();

    // Check appointment is created
    $this->assertDatabaseHas('appointments', [
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_date' => $tomorrow.' 00:00:00',
        'appointment_time' => '10:00:00',
    ]);

    // Check notification is created for doctor
    $this->assertDatabaseHas('doctor_notifications', [
        'doctor_id' => $this->doctor->id,
        'type' => 'appointment_booked',
    ]);

    $notification = DoctorNotification::where('doctor_id', $this->doctor->id)
        ->where('type', 'appointment_booked')
        ->first();

    expect($notification->title)->toContain('حجز جديد')
        ->and($notification->body)->toContain($this->patient->name);

    // Verify HTTP requests were sent for doctor alert WhatsApp message
    Http::assertSent(function ($request) {
        return str_contains($request->url(), 'messages') &&
            str_contains($request['text']['body'], 'حجز جديد عبر واتساب');
    });
});
