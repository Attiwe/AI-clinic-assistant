<?php

use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'booking_slug' => 'dr-qr-test',
        'subscription_plan' => 'pro',
        'subscription_ends_at' => now()->addMonths(6),
        'is_active' => true,
    ]);
});

it('downloads the QR code as PNG for authenticated doctor', function () {
    $response = $this->actingAs($this->doctor)
        ->get(route('settings.qr-code.download'));

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'image/svg+xml');
    $response->assertHeader('Content-Disposition', 'attachment; filename="clinic-qr-code.svg"');
});

it('generates the raw QR code image as PNG for authenticated doctor', function () {
    $response = $this->actingAs($this->doctor)
        ->get(route('settings.qr-code.image'));

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'image/svg+xml');
});

it('displays the print-friendly QR code page for authenticated doctor', function () {
    $response = $this->actingAs($this->doctor)
        ->get(route('settings.qr-code.print'));

    $response->assertStatus(200);
    $response->assertViewIs('settings.qr-print');
    $response->assertViewHas('doctor');
    $response->assertViewHas('bookingUrl', url('/book/dr-qr-test'));
});

it('aborts with 404 for QR code actions if doctor does not have booking slug', function () {
    $this->doctor->update(['booking_slug' => null]);

    $this->actingAs($this->doctor)
        ->get(route('settings.qr-code.download'))
        ->assertNotFound();

    $this->actingAs($this->doctor)
        ->get(route('settings.qr-code.image'))
        ->assertNotFound();

    $this->actingAs($this->doctor)
        ->get(route('settings.qr-code.print'))
        ->assertNotFound();
});

it('redirects unauthenticated users to login for QR code actions', function () {
    $this->get(route('settings.qr-code.download'))
        ->assertRedirect(route('login'));

    $this->get(route('settings.qr-code.image'))
        ->assertRedirect(route('login'));

    $this->get(route('settings.qr-code.print'))
        ->assertRedirect(route('login'));
});
