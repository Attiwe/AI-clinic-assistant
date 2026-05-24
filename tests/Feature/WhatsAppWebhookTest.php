<?php

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

beforeEach(function () {
    Queue::fake();

    // Create an active doctor that matches the instance name used in tests
    $this->doctor = Doctor::factory()->create([
        'whatsapp_phone_number_id' => 'clinic_instance',
        'is_active' => true,
    ]);
});

it('creates patient with LID if remoteJid is LID and no other info is available', function () {
    $payload = [
        'event' => 'messages.upsert',
        'instance' => 'clinic_instance',
        'data' => [
            'key' => [
                'remoteJid' => '221070707658864@lid',
                'fromMe' => false,
                'id' => 'TEST_MESSAGE_ID_123',
            ],
            'pushName' => 'Ibrahim Samy',
            'status' => 'DELIVERY_ACK',
            'message' => [
                'conversation' => 'احجز',
            ],
            'messageType' => 'conversation',
        ],
        'sender' => 'clinic_bot_number@s.whatsapp.net',
    ];

    $response = $this->postJson('/webhook/whatsapp', $payload);

    $response->assertSuccessful();

    // Check that patient was created with the LID
    $this->assertDatabaseHas('patients', [
        'doctor_id' => $this->doctor->id,
        'phone' => '221070707658864@lid',
        'whatsapp_lid' => '221070707658864@lid',
        'name' => 'Ibrahim Samy',
    ]);
});
