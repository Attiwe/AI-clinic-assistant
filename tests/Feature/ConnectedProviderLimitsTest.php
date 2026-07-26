<?php

use App\Models\Doctor;
use App\Models\Pharmacy;
use App\Models\ProviderType;
use App\Models\ServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed at least one provider type so we can create service providers
    $this->providerType = ProviderType::create([
        'slug' => App\Enums\ProviderType::Radiology,
        'name' => 'مركز أشعة',
        'name_en' => 'Radiology Center',
        'icon' => 'fa-radiation',
        'is_active' => true,
        'sort_order' => 1,
    ]);
});

it('enforces Starter subscription limits', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'basic', // basic is Starter
        'pharmacy_enabled' => true,
    ]);

    $this->actingAs($doctor);

    // 1. Add first pharmacy ✅
    $response = $this->post(route('settings.pharmacies.store'), [
        'name' => 'Pharm 1',
        'email' => 'pharm1@example.com',
        'password' => 'password123',
    ]);
    $response->assertRedirect(route('settings.pharmacies.index'));
    expect(Pharmacy::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(1);

    // 2. Add second pharmacy ❌
    $response = $this->post(route('settings.pharmacies.store'), [
        'name' => 'Pharm 2',
        'email' => 'pharm2@example.com',
        'password' => 'password123',
    ]);
    $response->assertRedirect(route('settings.pharmacies.index'));
    $response->assertSessionHas('error', 'لقد وصلت إلى الحد الأقصى لعدد الصيدليات المتصلة المسموح بها في اشتراكك.');
    expect(Pharmacy::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(1);

    // 3. Add first medical center ✅
    $response = $this->post(route('settings.service-providers.store'), [
        'name' => 'Center 1',
        'email' => 'center1@example.com',
        'password' => 'password123',
        'provider_type_id' => $this->providerType->id,
    ]);
    $response->assertRedirect(route('settings.service-providers.index'));
    expect(ServiceProvider::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(1);

    // 4. Add second medical center ✅
    $response = $this->post(route('settings.service-providers.store'), [
        'name' => 'Center 2',
        'email' => 'center2@example.com',
        'password' => 'password123',
        'provider_type_id' => $this->providerType->id,
    ]);
    $response->assertRedirect(route('settings.service-providers.index'));
    expect(ServiceProvider::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(2);

    // 5. Add third medical center ❌
    $response = $this->post(route('settings.service-providers.store'), [
        'name' => 'Center 3',
        'email' => 'center3@example.com',
        'password' => 'password123',
        'provider_type_id' => $this->providerType->id,
    ]);
    $response->assertRedirect(route('settings.service-providers.index'));
    $response->assertSessionHas('error', 'لقد وصلت إلى الحد الأقصى لعدد مراكز الأشعة/المختبرات المتصلة المسموح بها في اشتراكك.');
    expect(ServiceProvider::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(2);
});

it('enforces Pro subscription limits', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'pro',
        'pharmacy_enabled' => true,
    ]);

    $this->actingAs($doctor);

    // Add 4 medical centers ✅
    for ($i = 1; $i <= 4; $i++) {
        $response = $this->post(route('settings.service-providers.store'), [
            'name' => "Center {$i}",
            'email' => "center{$i}@example.com",
            'password' => 'password123',
            'provider_type_id' => $this->providerType->id,
        ]);
        $response->assertRedirect(route('settings.service-providers.index'));
    }
    expect(ServiceProvider::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(4);

    // Add 5th medical center ❌
    $response = $this->post(route('settings.service-providers.store'), [
        'name' => 'Center 5',
        'email' => 'center5@example.com',
        'password' => 'password123',
        'provider_type_id' => $this->providerType->id,
    ]);
    $response->assertRedirect(route('settings.service-providers.index'));
    $response->assertSessionHas('error', 'لقد وصلت إلى الحد الأقصى لعدد مراكز الأشعة/المختبرات المتصلة المسموح بها في اشتراكك.');
    expect(ServiceProvider::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(4);
});

it('allows unlimited connections for Clinic subscription', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'clinic',
        'pharmacy_enabled' => true,
    ]);

    $this->actingAs($doctor);

    // Add 3 pharmacies ✅ (unlimited)
    for ($i = 1; $i <= 3; $i++) {
        $response = $this->post(route('settings.pharmacies.store'), [
            'name' => "Pharm {$i}",
            'email' => "pharm{$i}@example.com",
            'password' => 'password123',
        ]);
        $response->assertRedirect(route('settings.pharmacies.index'));
    }
    expect(Pharmacy::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(3);

    // Add 5 medical centers ✅ (unlimited)
    for ($i = 1; $i <= 5; $i++) {
        $response = $this->post(route('settings.service-providers.store'), [
            'name' => "Center {$i}",
            'email' => "center{$i}@example.com",
            'password' => 'password123',
            'provider_type_id' => $this->providerType->id,
        ]);
        $response->assertRedirect(route('settings.service-providers.index'));
    }
    expect(ServiceProvider::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count())->toBe(5);
});
