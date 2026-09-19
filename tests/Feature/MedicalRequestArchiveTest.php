<?php

use App\Models\Doctor;
use App\Models\MedicalRequest;
use App\Models\Patient;
use App\Models\ProviderType;
use App\Models\ServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->providerType = ProviderType::create([
        'name' => 'مركز الأشعة',
        'name_en' => 'Radiology',
        'slug' => 'radiology',
        'icon' => 'fa-x-ray',
    ]);

    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);

    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->provider = ServiceProvider::create([
        'name' => 'مركز النيل للأشعة',
        'doctor_id' => $this->doctor->id,
        'provider_type_id' => $this->providerType->id,
        'email' => 'nile-radio@example.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
        'details' => ['auto_accept' => false],
    ]);

    $this->medicalRequest = MedicalRequest::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'أشعة رنين مغناطيسي للفقرات',
        'priority' => 'normal',
        'status' => 'pending',
    ]);
});

it('prevents doctor from archiving a medical request that is not cancelled', function () {
    // Current status is pending
    $response = $this->delete(route('medical-requests.destroy', $this->medicalRequest));

    $response->assertRedirect();
    $response->assertSessionHas('error');

    $this->assertNotSoftDeleted('medical_requests', [
        'id' => $this->medicalRequest->id,
    ]);
});

it('allows doctor to archive (soft delete) their medical request when it is cancelled', function () {
    $this->medicalRequest->update(['status' => 'cancelled']);

    $response = $this->delete(route('medical-requests.destroy', $this->medicalRequest));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertSoftDeleted('medical_requests', [
        'id' => $this->medicalRequest->id,
    ]);
});

it('shows archived medical requests when filtering by status=archived', function () {
    $this->medicalRequest->update(['status' => 'cancelled']);
    $this->medicalRequest->delete();

    $activeRequest = MedicalRequest::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'فحص دم نشط',
        'priority' => 'normal',
        'status' => 'pending',
    ]);

    $response = $this->get(route('medical-requests.global-index', ['status' => 'archived']));

    $response->assertSuccessful();
    $response->assertSee($this->medicalRequest->title);
    $response->assertDontSee($activeRequest->title);
});

it('allows doctor to restore an archived medical request', function () {
    $this->medicalRequest->update(['status' => 'cancelled']);
    $this->medicalRequest->delete();
    expect($this->medicalRequest->fresh()->trashed())->toBeTrue();

    $response = $this->post(route('medical-requests.restore', $this->medicalRequest));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertNotSoftDeleted('medical_requests', [
        'id' => $this->medicalRequest->id,
    ]);
});

it('allows doctor to permanently force delete an archived medical request when it is cancelled', function () {
    $this->medicalRequest->update(['status' => 'cancelled']);
    $this->medicalRequest->delete();

    $response = $this->delete(route('medical-requests.force-delete', $this->medicalRequest));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertModelMissing($this->medicalRequest);
});

it('prevents doctor from force deleting a medical request that is not cancelled', function () {
    $this->medicalRequest->delete();

    $response = $this->delete(route('medical-requests.force-delete', $this->medicalRequest));

    $response->assertRedirect();
    $response->assertSessionHas('error');

    $this->assertDatabaseHas('medical_requests', [
        'id' => $this->medicalRequest->id,
    ]);
});

it('prevents a doctor from archiving or restoring another doctor request', function () {
    $otherDoctor = Doctor::factory()->create();
    $this->actingAs($otherDoctor);

    // BelongsToDoctor global scope ensures other doctor cannot even locate the record (404)
    $response = $this->delete(route('medical-requests.destroy', $this->medicalRequest));
    $response->assertNotFound();

    // Soft delete it by owner
    $this->medicalRequest->delete();

    // Other doctor cannot restore
    $response = $this->post(route('medical-requests.restore', $this->medicalRequest));
    $response->assertNotFound();

    // Other doctor cannot force delete
    $response = $this->delete(route('medical-requests.force-delete', $this->medicalRequest));
    $response->assertNotFound();
});
