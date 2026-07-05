<?php

use App\Models\Branch;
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
    $pharmacy = Pharmacy::factory()->create(['doctor_id' => $this->doctor->id]);

    $response = $this->actingAs($this->doctor)
        ->delete(route('settings.pharmacies.destroy', $pharmacy));

    $response->assertRedirect(route('settings.pharmacies.index'));

    $this->assertDatabaseMissing('pharmacies', [
        'id' => $pharmacy->id,
    ]);
});

it('does not allow a doctor to delete another doctor\'s pharmacy', function () {
    $otherDoctor = Doctor::factory()->create();
    $pharmacy = Pharmacy::factory()->create(['doctor_id' => $otherDoctor->id]);

    $response = $this->actingAs($this->doctor)
        ->delete(route('settings.pharmacies.destroy', $pharmacy));

    $response->assertStatus(404);

    $this->assertDatabaseHas('pharmacies', [
        'id' => $pharmacy->id,
    ]);
});

it('allows doctors to save default pharmacies', function () {
    $pharmacy1 = Pharmacy::factory()->create(['doctor_id' => $this->doctor->id]);
    $pharmacy2 = Pharmacy::factory()->create(['doctor_id' => $this->doctor->id]);

    $response = $this->actingAs($this->doctor)
        ->post(route('settings.pharmacies.default'), [
            'default_pharmacy_ids' => [$pharmacy1->id, $pharmacy2->id],
        ]);

    $response->assertRedirect(route('settings.pharmacies.index'));

    $this->doctor->refresh();
    expect($this->doctor->default_pharmacy_ids)->toEqual([$pharmacy1->id, $pharmacy2->id]);
});

it('isolates pharmacies by branch', function () {
    $branch1 = Branch::factory()->create(['doctor_id' => $this->doctor->id]);
    $branch2 = Branch::factory()->create(['doctor_id' => $this->doctor->id]);

    $pharmacy1 = Pharmacy::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $branch1->id,
        'name' => 'صيدلية الفرع الأول',
    ]);

    $pharmacy2 = Pharmacy::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $branch2->id,
        'name' => 'صيدلية الفرع الثاني',
    ]);

    $this->actingAs($this->doctor);

    // Set branch 1 in session
    session(['current_branch_id' => $branch1->id]);

    // Should see pharmacy 1 but not pharmacy 2
    $this->assertTrue(Pharmacy::where('id', $pharmacy1->id)->exists());
    $this->assertFalse(Pharmacy::where('id', $pharmacy2->id)->exists());

    // Switch to branch 2
    session(['current_branch_id' => $branch2->id]);

    // Should see pharmacy 2 but not pharmacy 1
    $this->assertFalse(Pharmacy::where('id', $pharmacy1->id)->exists());
    $this->assertTrue(Pharmacy::where('id', $pharmacy2->id)->exists());
});
