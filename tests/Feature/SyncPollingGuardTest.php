<?php

use App\Models\Doctor;
use App\Models\ProviderType;
use App\Models\ServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('doctor notifications sync script enforces single timer, in-flight lock, 20s interval, and visibility pause', function () {
    $blade = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($blade)
        ->toContain('window.__doctorNotificationsSyncInitialized')
        ->toContain('window.__doctorNotificationsSyncTimer')
        ->toContain('clearInterval(window.__doctorNotificationsSyncTimer)')
        ->toContain('const SYNC_INTERVAL_MS = 20000;')
        ->toContain('if (isSyncing || document.hidden)')
        ->toContain("document.addEventListener('visibilitychange'")
        ->not->toContain('setInterval(syncDoctorNotifications, 5000)');
});

test('service provider notifications sync script enforces single timer, in-flight lock, 20s interval, and visibility pause', function () {
    $blade = file_get_contents(resource_path('views/layouts/service_provider.blade.php'));

    expect($blade)
        ->toContain('window.__spNotificationsSyncInitialized')
        ->toContain('window.__spNotificationsSyncTimer')
        ->toContain('clearInterval(window.__spNotificationsSyncTimer)')
        ->toContain('const SYNC_INTERVAL_MS = 20000;')
        ->toContain('if (isSyncing || document.hidden)')
        ->toContain("document.addEventListener('visibilitychange'")
        ->not->toContain('setInterval(syncProviderNotifications, 5000)');
});

test('service provider dashboard requests sync script enforces single timer, in-flight lock, 15s interval, and visibility pause', function () {
    $blade = file_get_contents(resource_path('views/service-provider/dashboard.blade.php'));

    expect($blade)
        ->toContain('window.__spDashboardSyncTimer')
        ->toContain('window.__spDashboardSyncListenersBound')
        ->toContain('clearInterval(window.__spDashboardSyncTimer)')
        ->toContain('const DASHBOARD_SYNC_INTERVAL_MS = 15000;')
        ->toContain('if (isDashboardSyncing || document.hidden)')
        ->toContain("document.addEventListener('visibilitychange'")
        ->not->toContain('setInterval(syncDashboard, 4000)');
});

test('sync endpoints remain intact and return successful json responses', function () {
    $doctor = Doctor::factory()->create();
    $this->actingAs($doctor)
        ->getJson(route('notifications.sync'))
        ->assertOk()
        ->assertJsonStructure(['unread_count', 'unread_followups_count', 'notifications']);

    $providerType = ProviderType::create([
        'name' => 'مركز الأشعة',
        'name_en' => 'Radiology',
        'slug' => 'radiology',
        'icon' => 'fa-x-ray',
    ]);

    $provider = ServiceProvider::create([
        'name' => 'مركز النيل للأشعة',
        'doctor_id' => $doctor->id,
        'provider_type_id' => $providerType->id,
        'email' => 'nile-radio@example.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
        'details' => ['auto_accept' => false],
    ]);

    $this->actingAs($provider, 'service_provider')
        ->getJson(route('service-provider.notifications.sync'))
        ->assertOk()
        ->assertJsonStructure(['unread_count', 'notifications']);

    $this->actingAs($provider, 'service_provider')
        ->getJson(route('service-provider.requests.sync'))
        ->assertOk()
        ->assertJsonStructure(['pending_requests']);
});
