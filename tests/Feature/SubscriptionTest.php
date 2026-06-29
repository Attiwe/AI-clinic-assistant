<?php

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Pharmacy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows subscription page for authenticated user', function () {
    $doctor = Doctor::factory()->create();
    $response = $this->actingAs($doctor)
        ->get(route('subscription.index'))
        ->assertSuccessful();

    // Verify updated quarterly pricing are displayed
    $response->assertSee('2,997');
    $response->assertSee('4,497');
    $response->assertSee('7,497');

    // Verify discount badge / save texts are not displayed
    $response->assertDontSee('وفر');
    $response->assertDontSee('عند الدفع ربع السنوي');
});

it('redirects to subscription when trial expired', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'created_at' => now()->subDays(20),
        'subscription_ends_at' => now()->subDays(6),
    ]);

    $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertRedirect(route('subscription.index'));
});

it('allows access for active subscription', function () {
    $doctor = Doctor::factory()->create();

    $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertSuccessful();
});

it('prevents access to dashboard for unauthenticated users', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('shows trial days remaining', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'created_at' => now()->subDays(7),
        'subscription_ends_at' => now()->addDays(7),
    ]);

    expect($doctor->trialDaysRemaining())->toBeGreaterThanOrEqual(6);
    expect($doctor->isOnTrial())->toBeTrue();
});

it('shows pharmacy links and stats when pharmacy feature is enabled', function () {
    $doctor = Doctor::factory()->create([
        'pharmacy_enabled' => true,
    ]);

    $response = $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertSuccessful();

    $response->assertSee('الصيدليات المرتبطة');
    $response->assertSee('أدوية العيادة');
    $response->assertSee('مبيعات العيادة');
    $response->assertSee('تسجيل بيع');
    $response->assertSee('إضافة دواء');
});

it('hides pharmacy links and stats when pharmacy feature is disabled', function () {
    $doctor = Doctor::factory()->create([
        'pharmacy_enabled' => false,
    ]);

    $response = $this->actingAs($doctor)
        ->get(route('dashboard'))
        ->assertSuccessful();

    $response->assertDontSee('الصيدليات المرتبطة');
    $response->assertDontSee('أدوية العيادة');
    $response->assertDontSee('مبيعات العيادة');
    $response->assertDontSee('تسجيل بيع');
    $response->assertDontSee('إضافة دواء');
});

it('allows active trial doctor to access all features', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'trial',
        'subscription_ends_at' => now()->addDays(5),
        'pharmacy_enabled' => false,
    ]);

    expect($doctor->hasFeature('pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('clinic_pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('sales'))->toBeTrue()
        ->and($doctor->hasFeature('external_pharmacy_connection'))->toBeTrue()
        ->and($doctor->hasFeature('ai'))->toBeTrue();
});

it('prevents basic plan doctor from creating more than 1 branch', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'basic',
    ]);

    // Create 1 branch explicitly (factory creates it)
    Branch::factory()->count(1)->create(['doctor_id' => $doctor->id]);

    expect($doctor->branches()->count())->toBe(1);

    $this->actingAs($doctor);

    // Try to create a second branch via POST
    $response = $this->post(route('branches.store'), [
        'name' => 'الفرع الثاني',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('branches.index'));
    $response->assertSessionHas('error');
    expect($doctor->branches()->count())->toBe(1);
});

it('allows basic plan doctor to access external pharmacy connection, but restricts clinic pharmacy or sales', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'basic',
        'pharmacy_enabled' => true,
    ]);

    $this->actingAs($doctor);

    // Assert hasFeature
    expect($doctor->hasFeature('external_pharmacy_connection'))->toBeTrue()
        ->and($doctor->hasFeature('pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('clinic_pharmacy'))->toBeFalse()
        ->and($doctor->hasFeature('sales'))->toBeFalse();

    // Assert middleware permits/blocks access
    $this->get(route('settings.pharmacies.index'))->assertSuccessful();
    $this->get(route('clinic-medicines.index'))->assertForbidden();
    $this->get(route('clinic-sales.index'))->assertForbidden();
});

it('allows pro plan doctor to access all features but limits branches to 2', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'pro',
        'subscription_ends_at' => now()->addMonth(),
        'pharmacy_enabled' => true,
    ]);

    expect($doctor->hasFeature('pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('clinic_pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('sales'))->toBeTrue()
        ->and($doctor->hasFeature('external_pharmacy_connection'))->toBeTrue()
        ->and($doctor->maxBranches())->toBe(2);

    // Create 2 branches explicitly
    Branch::factory()->count(2)->create(['doctor_id' => $doctor->id]);
    expect($doctor->branches()->count())->toBe(2);

    $this->actingAs($doctor);

    // Try to create a third branch via POST
    $response = $this->post(route('branches.store'), [
        'name' => 'الفرع الثالث',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('branches.index'));
    $response->assertSessionHas('error');
    expect($doctor->branches()->count())->toBe(2);
});

it('allows clinic plan doctor to access all features and have unlimited branches', function () {
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'clinic',
        'subscription_ends_at' => now()->addMonth(),
        'pharmacy_enabled' => true,
    ]);

    expect($doctor->hasFeature('pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('clinic_pharmacy'))->toBeTrue()
        ->and($doctor->hasFeature('sales'))->toBeTrue()
        ->and($doctor->hasFeature('external_pharmacy_connection'))->toBeTrue()
        ->and($doctor->maxBranches())->toBeNull();

    // Can create unlimited branches
    Branch::factory()->count(5)->create(['doctor_id' => $doctor->id]);
    expect($doctor->branches()->count())->toBe(5);
});

it('enforces pharmacy limits on Starter, Pro, and Clinic plans', function () {
    // 1. Starter (basic): 1 pharmacy limit
    $starterDoc = Doctor::factory()->create([
        'subscription_plan' => 'basic',
        'pharmacy_enabled' => true,
    ]);
    Pharmacy::factory()->create(['doctor_id' => $starterDoc->id]);

    $this->actingAs($starterDoc);
    $response = $this->post(route('settings.pharmacies.store'), [
        'name' => 'صيدلية ثانية',
        'email' => 'p2@example.com',
        'password' => 'secret123',
    ]);
    $response->assertRedirect(route('settings.pharmacies.index'));
    $response->assertSessionHas('error');
    expect(Pharmacy::withoutGlobalScopes()->where('doctor_id', $starterDoc->id)->count())->toBe(1);

    // 2. Pro: 2 pharmacies limit
    $proDoc = Doctor::factory()->create([
        'subscription_plan' => 'pro',
        'pharmacy_enabled' => true,
    ]);
    Pharmacy::factory()->count(2)->create(['doctor_id' => $proDoc->id]);

    $this->actingAs($proDoc);
    $response = $this->post(route('settings.pharmacies.store'), [
        'name' => 'صيدلية ثالثة',
        'email' => 'p3@example.com',
        'password' => 'secret123',
    ]);
    $response->assertRedirect(route('settings.pharmacies.index'));
    $response->assertSessionHas('error');
    expect(Pharmacy::withoutGlobalScopes()->where('doctor_id', $proDoc->id)->count())->toBe(2);

    // 3. Clinic: unlimited pharmacies
    $clinicDoc = Doctor::factory()->create([
        'subscription_plan' => 'clinic',
        'pharmacy_enabled' => true,
    ]);
    Pharmacy::factory()->count(3)->create(['doctor_id' => $clinicDoc->id]);

    $this->actingAs($clinicDoc);
    $response = $this->post(route('settings.pharmacies.store'), [
        'name' => 'صيدلية رابعة',
        'email' => 'p4@example.com',
        'password' => 'secret123',
    ]);
    $response->assertRedirect(route('settings.pharmacies.index'));
    $response->assertSessionHas('created_pharmacy');
    expect(Pharmacy::withoutGlobalScopes()->where('doctor_id', $clinicDoc->id)->count())->toBe(4);
});
