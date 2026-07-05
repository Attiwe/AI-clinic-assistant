<?php

use App\Enums\ServiceRequestStatus;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\MedicalProvider;
use App\Models\Patient;
use App\Models\ProviderServiceCatalog;
use App\Models\ServiceRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->provider = MedicalProvider::factory()->create([
        'is_active' => true,
        'is_verified' => true,
    ]);
    $this->catalogItem = ProviderServiceCatalog::factory()->create([
        'provider_id' => $this->provider->id,
    ]);
});

it('allows a doctor to create a service request draft', function () {
    $this->actingAs($this->doctor);

    $response = $this->post(route('service-requests.store'), [
        'patient_id' => $this->patient->id,
        'provider_id' => $this->provider->id,
        'type' => 'تحليل',
        'title' => 'تحليل صورة دم كاملة',
        'catalog_item_id' => $this->catalogItem->id,
        'urgency' => 'routine',
        'send_immediately' => '0',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('service_requests', [
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'provider_id' => $this->provider->id,
        'status' => ServiceRequestStatus::Draft->value,
        'title' => 'تحليل صورة دم كاملة',
    ]);
});

it('allows a doctor to send a service request draft', function () {
    $this->actingAs($this->doctor);

    $request = ServiceRequest::factory()->draft()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'provider_id' => $this->provider->id,
    ]);

    $response = $this->post(route('service-requests.send', $request));

    $response->assertRedirect();
    $this->assertEquals(ServiceRequestStatus::PendingAcceptance, $request->fresh()->status);
});

it('allows a provider to accept a pending service request', function () {
    $request = ServiceRequest::factory()->sent()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'provider_id' => $this->provider->id,
    ]);

    $response = $this->actingAs($this->provider, 'provider')
        ->post(route('provider.requests.accept', $request));

    $response->assertRedirect();
    $this->assertEquals(ServiceRequestStatus::Accepted, $request->fresh()->status);
});

it('allows a provider to complete a service request', function () {
    $request = ServiceRequest::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'provider_id' => $this->provider->id,
        'status' => ServiceRequestStatus::InProgress,
    ]);

    $response = $this->actingAs($this->provider, 'provider')
        ->post(route('provider.requests.complete', $request), [
            'result_summary' => 'نسبة الهيموجلوبين طبيعية',
            'provider_report' => 'جميع الخلايا بنسب مقبولة طبياً.',
        ]);

    $response->assertRedirect();
    $this->assertEquals(ServiceRequestStatus::Completed, $request->fresh()->status);
    $this->assertEquals('نسبة الهيموجلوبين طبيعية', $request->fresh()->result_summary);
});

it('prevents a doctor from viewing another doctor\'s request', function () {
    $otherDoctor = Doctor::factory()->create();
    $request = ServiceRequest::factory()->draft()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'provider_id' => $this->provider->id,
    ]);

    $this->actingAs($otherDoctor);

    $response = $this->get(route('service-requests.show', $request));

    $response->assertStatus(404);
});

it('allows a doctor to register a new medical provider', function () {
    $this->actingAs($this->doctor);

    $response = $this->post(route('service-requests.providers.store-provider'), [
        'name' => 'معمل البرج الجديد',
        'type' => 'laboratory',
        'email' => 'newlab@example.com',
        'password' => 'password123',
        'phone' => '01234567890',
        'city' => 'القاهرة',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('created_provider');
    $this->assertDatabaseHas('medical_providers', [
        'name' => 'معمل البرج الجديد',
        'email' => 'newlab@example.com',
        'is_verified' => true,
    ]);

    // Check if automatically favorited
    $newProvider = MedicalProvider::where('email', 'newlab@example.com')->first();
    $this->assertTrue($this->doctor->favoriteProviders()->where('provider_id', $newProvider->id)->exists());
});

it('allows a doctor to update a provider they own', function () {
    $this->actingAs($this->doctor);

    $provider = MedicalProvider::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'معمل النيل القديم',
    ]);

    $response = $this->put(route('service-requests.providers.update-provider', $provider), [
        'name' => 'معمل النيل المحدث',
        'type' => 'laboratory',
        'email' => $provider->email,
        'phone' => '01010101010',
    ]);

    $response->assertRedirect();
    $this->assertEquals('معمل النيل المحدث', $provider->fresh()->name);
});

it('allows a doctor to toggle active status of a provider they own', function () {
    $this->actingAs($this->doctor);

    $provider = MedicalProvider::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_active' => true,
    ]);

    $response = $this->post(route('service-requests.providers.toggle-active-provider', $provider));

    $response->assertRedirect();
    $this->assertFalse($provider->fresh()->is_active);
});

it('isolates medical providers by branch', function () {
    $branch1 = Branch::factory()->create(['doctor_id' => $this->doctor->id]);
    $branch2 = Branch::factory()->create(['doctor_id' => $this->doctor->id]);

    $provider1 = MedicalProvider::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $branch1->id,
        'name' => 'معمل الفرع الأول',
    ]);

    $provider2 = MedicalProvider::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $branch2->id,
        'name' => 'معمل الفرع الثاني',
    ]);

    $this->actingAs($this->doctor);

    // Set branch 1 in session
    session(['current_branch_id' => $branch1->id]);

    // Should see provider 1 but not provider 2
    $this->assertTrue(MedicalProvider::where('id', $provider1->id)->exists());
    $this->assertFalse(MedicalProvider::where('id', $provider2->id)->exists());

    // Switch to branch 2
    session(['current_branch_id' => $branch2->id]);

    // Should see provider 2 but not provider 1
    $this->assertFalse(MedicalProvider::where('id', $provider1->id)->exists());
    $this->assertTrue(MedicalProvider::where('id', $provider2->id)->exists());
});
