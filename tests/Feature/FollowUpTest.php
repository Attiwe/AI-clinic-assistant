<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'status' => 'completed',
    ]);
});

it('lists follow-ups', function () {
    FollowUp::factory()->count(3)->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
    ]);

    $this->get(route('follow-ups.index'))->assertSuccessful();
});

it('shows follow-up details', function () {
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
    ]);

    $this->get(route('follow-ups.show', $followUp))->assertSuccessful();
});

it('marks a follow-up as reviewed', function () {
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'requires_doctor_review' => true,
        'patient_reply' => 'أشعر بتحسن',
    ]);

    $this->post(route('follow-ups.review', $followUp))
        ->assertSessionHas('success');

    expect($followUp->fresh()->doctor_reviewed_at)->not->toBeNull();
    expect($followUp->fresh()->requires_doctor_review)->toBeFalse();
});

it('prevents accessing another doctors follow-up', function () {
    $otherDoctor = Doctor::factory()->create();
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $otherDoctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
    ]);

    $this->get(route('follow-ups.show', $followUp))->assertNotFound();
});

it('sends follow-up message successfully', function () {
    $this->doctor->update([
        'whatsapp_phone_number_id' => '1088746080990893', // sandbox
        'whatsapp_access_token' => 'test_access_token',
    ]);

    Http::fake([
        'graph.facebook.com/*' => Http::response([
            'messaging_product' => 'whatsapp',
            'contacts' => [['input' => '201150629726', 'wa_id' => '201150629726']],
            'messages' => [['id' => 'wamid.HBgL...']],
        ], 200),
    ]);

    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'status' => 'pending',
        'scheduled_at' => now()->subMinutes(10),
    ]);

    $this->post(route('follow-ups.send', $followUp))
        ->assertSessionHas('success');

    $followUp->refresh();
    expect($followUp->status)->toBe('sent');
});

it('handles whatsapp api failure when sending follow-up', function () {
    $this->doctor->update([
        'whatsapp_phone_number_id' => '1088746080990893', // sandbox
        'whatsapp_access_token' => 'test_access_token',
    ]);

    Http::fake([
        'graph.facebook.com/*' => Http::response([
            'error' => [
                'message' => 'Authentication Error',
                'type' => 'OAuthException',
                'code' => 190,
            ],
        ], 401),
    ]);

    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'status' => 'pending',
        'scheduled_at' => now()->subMinutes(10),
    ]);

    $this->post(route('follow-ups.send', $followUp))
        ->assertSessionHas('error');

    $followUp->refresh();
    expect($followUp->status)->toBe('missed');
});

it('allows a doctor to restore a cancelled (soft-deleted) follow-up', function () {
    $followUp = FollowUp::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'appointment_id' => $this->appointment->id,
        'status' => 'sent',
    ]);

    // Cancel (soft-delete) the follow-up
    $followUp->delete();

    // Verify it is trashed
    expect($followUp->trashed())->toBeTrue();

    // Post to restore route
    $response = $this->post(route('follow-ups.restore', $followUp->id));
    $response->assertRedirect();
    $response->assertSessionHas('success');

    // Verify it is restored
    $followUp->refresh();
    expect($followUp->trashed())->toBeFalse();
});
