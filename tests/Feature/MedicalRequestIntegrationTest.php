<?php

use App\Events\MedicalRequestStatusChanged;
use App\Listeners\NotifyDoctorOfStatusChange;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\MedicalRequest;
use App\Models\Patient;
use App\Models\ProviderType;
use App\Models\Radiology;
use App\Models\ServiceProvider;
use App\Models\ServiceProviderNotification;
use App\Services\ServiceProviderNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed provider types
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
});

it('allows doctor to view global requests index', function () {
    $response = $this->get(route('medical-requests.global-index'));
    $response->assertSuccessful();
});

it('allows doctor to view patient requests index', function () {
    $response = $this->get(route('medical-requests.index', $this->patient));
    $response->assertSuccessful();
});

it('allows doctor to create a medical request and syncs with radiology', function () {
    $data = [
        'service_provider_id' => $this->provider->id,
        'request_type' => 'radiology',
        'title' => 'أشعة مقطعية على الصدر',
        'priority' => 'urgent',
        'body_part' => 'الصدر',
        'clinical_info' => 'اشتباه التهاب رئوي',
        'description' => 'بروتوكول أشعة مقطعية بصبغة',
    ];

    $response = $this->post(route('medical-requests.store', $this->patient), $data);

    $response->assertRedirect(route('medical-requests.index', $this->patient));

    // Assert request exists in DB
    $this->assertDatabaseHas('medical_requests', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'title' => 'أشعة مقطعية على الصدر',
        'status' => 'pending',
    ]);

    // Assert linked Radiology record was automatically created in patient medical profile
    $this->assertDatabaseHas('radiologies', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة مقطعية على الصدر',
        'type' => 'xray',
        'status' => 'pending',
        'service_provider_id' => $this->provider->id,
    ]);
});

it('allows doctor to cancel a pending request', function () {
    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'أشعة للتحليل',
        'priority' => 'normal',
        'status' => 'pending',
    ]);

    $response = $this->post(route('medical-requests.cancel', $request));

    $response->assertRedirect();
    $this->assertEquals('cancelled', $request->fresh()->status->value);
});

it('allows service provider to login and access dashboard', function () {
    // Logout current auth doctor first
    auth()->logout();

    $response = $this->post(route('service-provider.login.post'), [
        'email' => 'nile-radio@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('service-provider.dashboard'));
    $this->assertAuthenticatedAs($this->provider, 'service_provider');
});

it('allows service provider to update request status', function () {
    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'أشعة للاختبار',
        'priority' => 'normal',
        'status' => 'pending',
    ]);

    // Authenticate as service provider
    $this->actingAs($this->provider, 'service_provider');

    $response = $this->post(route('service-provider.requests.update-status', $request), [
        'status' => 'received',
        'notes' => 'تم استلام الطلب وبدء التحضير.',
    ]);

    $response->assertRedirect(route('service-provider.requests.show', $request));
    $this->assertEquals('received', $request->fresh()->status->value);
});

it('allows service provider to complete request and sync back results', function () {
    Storage::fake('local');

    // Create request and linked radiology record
    $radiology = Radiology::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'type' => 'xray',
        'title' => 'فحص للربط',
        'radiology_date' => now()->toDateString(),
        'status' => 'pending',
    ]);

    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'فحص للربط',
        'priority' => 'normal',
        'status' => 'in_progress',
        'radiology_id' => $radiology->id,
    ]);

    $this->actingAs($this->provider, 'service_provider');

    $file1 = UploadedFile::fake()->image('result.jpg', 600, 600);
    $file2 = UploadedFile::fake()->create('report.pdf', 300, 'application/pdf');

    $response = $this->post(route('service-provider.requests.complete', $request), [
        'result_summary' => 'التقرير يوضح عدم وجود كسور أو التهابات.',
        'center_notes' => 'الفحص تم باستخدام جهاز 64 مقطع.',
        'is_abnormal' => false,
        'files' => [$file1, $file2],
    ]);

    $response->assertRedirect(route('service-provider.requests.show', $request));
    $request->refresh();

    // Assert request status is completed
    $this->assertEquals('completed', $request->status->value);
    $this->assertEquals('التقرير يوضح عدم وجود كسور أو التهابات.', $request->result_summary);

    // Assert attachments exist on disk
    $this->assertCount(2, $request->attachments);
    foreach ($request->attachments as $attachment) {
        Storage::disk('local')->assertExists($attachment->file_path);
    }

    // Assert results are synced back to Patient's main Radiology record
    $radiology->refresh();
    $this->assertEquals('التقرير يوضح عدم وجود كسور أو التهابات.', $radiology->result);
    $this->assertEquals('normal', $radiology->status->value);
    $this->assertCount(2, $radiology->files);
});

it('allows doctor to download request attachment', function () {
    Storage::fake('local');
    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'فحص للتحميل',
        'priority' => 'normal',
        'status' => 'completed',
    ]);

    $file = UploadedFile::fake()->create('report.pdf', 300, 'application/pdf');
    $path = $file->store('attachments');

    $attachment = $request->attachments()->create([
        'uploaded_by_type' => 'service_provider',
        'uploaded_by_id' => $this->provider->id,
        'file_path' => $path,
        'original_name' => 'report.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 300 * 1024,
    ]);

    $response = $this->get(route('medical-requests.download', $attachment));
    $response->assertSuccessful();
    $response->assertHeader('Content-Disposition', 'attachment; filename=report.pdf');
});

it('allows doctor to view request attachment inline', function () {
    Storage::fake('local');
    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'فحص للمعاينة',
        'priority' => 'normal',
        'status' => 'completed',
    ]);

    $file = UploadedFile::fake()->create('report.pdf', 300, 'application/pdf');
    $path = $file->store('attachments');

    $attachment = $request->attachments()->create([
        'uploaded_by_type' => 'service_provider',
        'uploaded_by_id' => $this->provider->id,
        'file_path' => $path,
        'original_name' => 'report.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 300 * 1024,
    ]);

    $response = $this->get(route('medical-requests.view-attachment', $attachment));
    $response->assertSuccessful();
    $response->assertHeader('Content-Disposition', 'inline; filename="report.pdf"');
});

it('allows doctor to create a medical request globally and select a patient', function () {
    $data = [
        'patient_id' => $this->patient->id,
        'service_provider_id' => $this->provider->id,
        'request_type' => 'radiology',
        'title' => 'أشعة مقطعية عالمية',
        'priority' => 'urgent',
        'body_part' => 'الرأس',
    ];

    $response = $this->post(route('medical-requests.store-global'), $data);

    $response->assertRedirect(route('medical-requests.global-index'));

    $this->assertDatabaseHas('medical_requests', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'title' => 'أشعة مقطعية عالمية',
        'status' => 'pending',
    ]);
});

it('prevents duplicate service provider notifications for the same request', function () {
    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'أشعة تكرار',
        'priority' => 'normal',
        'status' => 'pending',
    ]);

    $service = app(ServiceProviderNotificationService::class);

    // Send notification twice
    $first = $service->sendNewRequestNotification($request);
    $second = $service->sendNewRequestNotification($request);

    // Should return the same notification, not create a duplicate
    expect($first->id)->toBe($second->id);
    expect(ServiceProviderNotification::where('service_provider_id', $this->provider->id)->count())->toBe(1);
});

it('prevents duplicate doctor notifications for the same status change', function () {
    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'أشعة حالة مكررة',
        'priority' => 'normal',
        'status' => 'received',
    ]);

    $event = new MedicalRequestStatusChanged($request, 'تم الاستلام');

    // Dispatch event listener twice
    $listener = new NotifyDoctorOfStatusChange;
    $listener->handle($event);
    $listener->handle($event);

    // Should only create one notification
    $count = DoctorNotification::where('doctor_id', $this->doctor->id)
        ->where('type', 'medical_request_status_changed')
        ->count();

    expect($count)->toBe(1);
});

it('returns notification data from service provider sync endpoint', function () {
    // Create a notification for the provider
    ServiceProviderNotification::create([
        'service_provider_id' => $this->provider->id,
        'type' => 'new_medical_request',
        'title' => 'طلب فحص جديد',
        'body' => 'تم استلام طلب فحص جديد.',
        'data' => ['request_id' => 999],
        'unique_notification_key' => 'test_sync_1',
    ]);

    $this->actingAs($this->provider, 'service_provider');

    $response = $this->getJson(route('service-provider.notifications.sync'));

    $response->assertSuccessful()
        ->assertJsonStructure([
            'unread_count',
            'notifications' => [
                '*' => ['id', 'title', 'body', 'data', 'created_at_human', 'is_read'],
            ],
        ])
        ->assertJsonPath('unread_count', 1)
        ->assertJsonCount(1, 'notifications');
});

it('allows doctor to upload PDF lab report attachment directly to medical request', function () {
    Storage::fake('local');

    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'lab_test',
        'title' => 'تحليل فحص شامل',
        'priority' => 'normal',
        'status' => 'pending',
    ]);

    $pdf = UploadedFile::fake()->create('lab_report.pdf', 1024, 'application/pdf');

    $response = $this->actingAs($this->doctor)->post(route('medical-requests.upload-attachment', $request), [
        'files' => [$pdf],
        'result_summary' => 'نتيجة تحاليل سليمة',
        'mark_completed' => 1,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $request->refresh();
    expect($request->status->value)->toBe('completed');
    expect($request->result_summary)->toBe('نتيجة تحاليل سليمة');
    expect($request->attachments)->toHaveCount(1);
    expect($request->attachments->first()->original_name)->toBe('lab_report.pdf');
});

it('renders radiology and lab specific input sections on the create form', function () {
    $response = $this->get(route('medical-requests.create', $this->patient));

    $response->assertSuccessful();
    $response->assertSee('id="radiology-specific-fields"', false);
    $response->assertSee('id="lab-specific-fields"', false);
    $response->assertSee('name="radiology_modality"', false);
    $response->assertSee('name="contrast_required"', false);
    $response->assertSee('name="sample_type"', false);
    $response->assertSee('name="fasting_required"', false);
});

it('stores radiology-specific details and maps modality to linked radiology record', function () {
    $data = [
        'service_provider_id' => $this->provider->id,
        'request_type' => 'radiology',
        'title' => 'أشعة مقطعية على البطن',
        'priority' => 'normal',
        'body_part' => 'البطن',
        'radiology_modality' => 'ct_scan',
        'contrast_required' => 'with_contrast',
    ];

    $response = $this->post(route('medical-requests.store', $this->patient), $data);
    $response->assertRedirect(route('medical-requests.index', $this->patient));

    $medicalRequest = MedicalRequest::where('title', 'أشعة مقطعية على البطن')->firstOrFail();

    expect($medicalRequest->details)->toBe([
        'radiology_modality' => 'ct_scan',
        'contrast_required' => 'with_contrast',
    ]);
    expect($medicalRequest->formattedDetails())->toBe([
        'نوع الأشعة' => 'أشعة مقطعية (CT Scan)',
        'استخدام الصبغة' => 'بصبغة',
    ]);
    expect($medicalRequest->radiology->type->value)->toBe('ct_scan');
});

it('stores lab-specific details and links lab_test radiology record', function () {
    $labProviderType = ProviderType::create([
        'name' => 'معمل تحاليل',
        'name_en' => 'Laboratory',
        'slug' => 'laboratory',
        'icon' => 'fa-vial',
    ]);

    $labProvider = ServiceProvider::create([
        'name' => 'معمل البرج',
        'doctor_id' => $this->doctor->id,
        'provider_type_id' => $labProviderType->id,
        'email' => 'borg-lab@example.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
        'details' => ['auto_accept' => false],
    ]);

    $data = [
        'service_provider_id' => $labProvider->id,
        'request_type' => 'lab_test',
        'title' => 'دهون وثلاثي (Lipid Profile)',
        'priority' => 'normal',
        'sample_type' => 'blood',
        'fasting_required' => '8_12_hours',
    ];

    $response = $this->post(route('medical-requests.store', $this->patient), $data);
    $response->assertRedirect(route('medical-requests.index', $this->patient));

    $medicalRequest = MedicalRequest::where('title', 'دهون وثلاثي (Lipid Profile)')->firstOrFail();

    expect($medicalRequest->body_part)->toBeNull();
    expect($medicalRequest->details)->toBe([
        'sample_type' => 'blood',
        'fasting_required' => '8_12_hours',
    ]);
    expect($medicalRequest->formattedDetails())->toBe([
        'نوع العينة' => 'دم (Blood)',
        'التحضير / الصيام' => 'صيام 8 - 12 ساعة',
    ]);
    expect($medicalRequest->radiology->type->value)->toBe('lab_test');
});

it('allows service provider to complete request without result_summary', function () {
    Storage::fake('local');

    $request = MedicalRequest::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'service_provider_id' => $this->provider->id,
        'provider_type_id' => $this->providerType->id,
        'request_type' => 'radiology',
        'title' => 'فحص بدون ملخص',
        'priority' => 'normal',
        'status' => 'in_progress',
    ]);

    $this->actingAs($this->provider, 'service_provider');

    $file = UploadedFile::fake()->create('report.pdf', 300, 'application/pdf');

    $response = $this->post(route('service-provider.requests.complete', $request), [
        'result_summary' => '',
        'files' => [$file],
    ]);

    $response->assertRedirect(route('service-provider.requests.show', $request));
    $request->refresh();

    expect($request->status->value)->toBe('completed');
    expect($request->result_summary)->toBeNull();
    expect($request->attachments)->toHaveCount(1);
});
