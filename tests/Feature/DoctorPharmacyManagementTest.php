<?php

use App\Models\Doctor;
use App\Models\Pharmacy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
});

it('allows authenticated doctors to view pharmacy management page', function () {
    $response = $this->actingAs($this->doctor)
        ->get(route('settings.pharmacies.index'));

    $response->assertStatus(200);
});

it('allows doctors to register a new pharmacy and get sharing details', function () {
    $response = $this->actingAs($this->doctor)
        ->post(route('settings.pharmacies.store'), [
            'name' => 'صيدلية النور',
            'email' => 'alnoor@example.com',
            'password' => 'secret123',
            'phone' => '01123456789',
            'address' => 'شارع الجلاء، القاهرة',
        ]);

    $response->assertRedirect(route('settings.pharmacies.index'));
    $response->assertSessionHas('created_pharmacy');

    $this->assertDatabaseHas('pharmacies', [
        'name' => 'صيدلية النور',
        'email' => 'alnoor@example.com',
        'phone' => '01123456789',
        'address' => 'شارع الجلاء، القاهرة',
    ]);

    $pharmacy = Pharmacy::where('email', 'alnoor@example.com')->first();
    expect(Hash::check('secret123', $pharmacy->password))->toBeTrue();

    // Verify sharing details
    $created = session('created_pharmacy');
    expect($created['name'])->toBe('صيدلية النور');
    expect($created['email'])->toBe('alnoor@example.com');
    expect($created['password'])->toBe('secret123');
    expect($created['login_url'])->toBe(route('pharmacy.login'));
});

it('allows doctors to delete a pharmacy', function () {
    $pharmacy = Pharmacy::factory()->create();

    $response = $this->actingAs($this->doctor)
        ->delete(route('settings.pharmacies.destroy', $pharmacy));

    $response->assertRedirect(route('settings.pharmacies.index'));

    $this->assertDatabaseMissing('pharmacies', [
        'id' => $pharmacy->id,
    ]);
});

it('allows doctors to save default pharmacies', function () {
    $pharmacy1 = Pharmacy::factory()->create();
    $pharmacy2 = Pharmacy::factory()->create();

    $response = $this->actingAs($this->doctor)
        ->post(route('settings.pharmacies.default'), [
            'default_pharmacy_ids' => [$pharmacy1->id, $pharmacy2->id],
        ]);

    $response->assertRedirect(route('settings.pharmacies.index'));

    $this->doctor->refresh();
    expect($this->doctor->default_pharmacy_ids)->toEqual([$pharmacy1->id, $pharmacy2->id]);
});
