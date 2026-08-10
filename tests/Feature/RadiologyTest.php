<?php

use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Radiology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('lists radiologies for a patient', function () {
    Radiology::factory()->count(3)->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $this->get(route('radiologies.index', $this->patient))
        ->assertSuccessful();
});

it('shows the create radiology form', function () {
    $this->get(route('radiologies.create', $this->patient))
        ->assertSuccessful();
});

it('creates a radiology record', function () {
    $data = [
        'type' => RadiologyType::Xray->value,
        'title' => 'أشعة صدر أمامية',
        'body_part' => 'الصدر',
        'radiology_date' => now()->format('Y-m-d'),
        'status' => RadiologyStatus::Pending->value,
        'result' => null,
        'notes' => 'ملاحظات اختبارية',
    ];

    $this->post(route('radiologies.store', $this->patient), $data)
        ->assertRedirect(route('radiologies.index', $this->patient));

    $this->assertDatabaseHas('radiologies', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة صدر أمامية',
        'type' => 'xray',
        'status' => 'pending',
    ]);
});

it('creates a radiology with files', function () {
    Storage::fake('local');

    $data = [
        'type' => RadiologyType::Xray->value,
        'title' => 'أشعة مع ملفات',
        'radiology_date' => now()->format('Y-m-d'),
        'status' => RadiologyStatus::Normal->value,
        'files' => [
            UploadedFile::fake()->image('xray1.jpg', 800, 600),
            UploadedFile::fake()->create('report.pdf', 500, 'application/pdf'),
        ],
    ];

    $this->post(route('radiologies.store', $this->patient), $data)
        ->assertRedirect(route('radiologies.index', $this->patient));

    $radiology = Radiology::where('title', 'أشعة مع ملفات')->first();
    expect($radiology)->not->toBeNull();
    expect($radiology->files)->toHaveCount(2);
});

it('allows direct PDF report upload on radiology details page', function () {
    Storage::fake('local');

    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'result' => null,
    ]);

    $pdf = UploadedFile::fake()->create('radiology_report.pdf', 1024, 'application/pdf');

    $response = $this->post(route('radiologies.upload-files', $radiology), [
        'files' => [$pdf],
        'result' => 'ملخص تقرير الأشعة السليم',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $radiology->refresh();
    expect($radiology->result)->toBe('ملخص تقرير الأشعة السليم');
    expect($radiology->files)->toHaveCount(1);
    expect($radiology->files->first()->original_name)->toBe('radiology_report.pdf');
});

it('shows radiology details', function () {
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $this->get(route('radiologies.show', $radiology))
        ->assertSuccessful()
        ->assertSee($radiology->title);
});

it('shows radiology edit form', function () {
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $this->get(route('radiologies.edit', $radiology))
        ->assertSuccessful();
});

it('updates a radiology record', function () {
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'عنوان قديم',
    ]);

    $this->put(route('radiologies.update', $radiology), [
        'type' => RadiologyType::Mri->value,
        'title' => 'عنوان محدث',
        'radiology_date' => now()->format('Y-m-d'),
        'status' => RadiologyStatus::Normal->value,
        'result' => 'نتيجة جديدة',
    ])->assertRedirect(route('radiologies.show', $radiology));

    $radiology->refresh();
    expect($radiology->title)->toBe('عنوان محدث');
    expect($radiology->type)->toBe(RadiologyType::Mri);
    expect($radiology->result)->toBe('نتيجة جديدة');
});

it('deletes a radiology record', function () {
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $this->delete(route('radiologies.destroy', $radiology))
        ->assertRedirect(route('radiologies.index', $this->patient));

    expect(Radiology::find($radiology->id))->toBeNull();
});

it('prevents accessing another doctors radiology', function () {
    $otherDoctor = Doctor::factory()->create();
    $otherPatient = Patient::factory()->create(['doctor_id' => $otherDoctor->id]);
    $radiology = Radiology::factory()->create([
        'patient_id' => $otherPatient->id,
        'doctor_id' => $otherDoctor->id,
    ]);

    $this->get(route('radiologies.show', $radiology))->assertNotFound();
});

it('links radiology to an appointment', function () {
    $appointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $data = [
        'type' => RadiologyType::CtScan->value,
        'title' => 'أشعة مقطعية',
        'radiology_date' => now()->format('Y-m-d'),
        'status' => RadiologyStatus::Pending->value,
        'appointment_id' => $appointment->id,
    ];

    $this->post(route('radiologies.store', $this->patient), $data)
        ->assertRedirect(route('radiologies.index', $this->patient));

    $radiology = Radiology::where('title', 'أشعة مقطعية')->first();
    expect($radiology->appointment_id)->toBe($appointment->id);
});

it('validates required fields when creating', function () {
    $this->post(route('radiologies.store', $this->patient), [])
        ->assertSessionHasErrors(['type', 'title', 'radiology_date', 'status']);
});

it('rejects future radiology date', function () {
    $data = [
        'type' => RadiologyType::Xray->value,
        'title' => 'أشعة مستقبلية',
        'radiology_date' => now()->addDays(5)->format('Y-m-d'),
        'status' => RadiologyStatus::Pending->value,
    ];

    $this->post(route('radiologies.store', $this->patient), $data)
        ->assertSessionHasErrors(['radiology_date']);
});

it('shows radiology section on patient profile', function () {
    Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة اختبارية للعرض',
    ]);

    $this->get(route('patients.show', $this->patient))
        ->assertSuccessful()
        ->assertSee('أشعة اختبارية للعرض')
        ->assertSee('الأشعة والتحاليل');
});

it('lists global radiologies for doctor', function () {
    Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة الصدر الكلية',
    ]);

    $this->get(route('radiologies.global-index'))
        ->assertSuccessful()
        ->assertSee('أشعة الصدر الكلية');
});

it('filters global radiologies by status', function () {
    Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة معلقة',
        'status' => RadiologyStatus::Pending->value,
    ]);

    Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة طبيعية',
        'status' => RadiologyStatus::Normal->value,
    ]);

    $this->get(route('radiologies.global-index', ['status' => 'pending']))
        ->assertSuccessful()
        ->assertSee('أشعة معلقة')
        ->assertDontSee('أشعة طبيعية');
});

it('allows downloading a radiology file', function () {
    Storage::fake('local');
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $file = UploadedFile::fake()->create('report.pdf', 300, 'application/pdf');
    $path = $file->store('radiology');

    $radiologyFile = $radiology->files()->create([
        'file_path' => $path,
        'original_name' => 'report.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 300 * 1024,
    ]);

    $response = $this->get(route('radiology-files.download', $radiologyFile));
    $response->assertSuccessful();
    $response->assertHeader('Content-Disposition', 'attachment; filename=report.pdf');
});

it('allows viewing a radiology file inline', function () {
    Storage::fake('local');
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $file = UploadedFile::fake()->create('report.pdf', 300, 'application/pdf');
    $path = $file->store('radiology');

    $radiologyFile = $radiology->files()->create([
        'file_path' => $path,
        'original_name' => 'report.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 300 * 1024,
    ]);

    $response = $this->get(route('radiology-files.view', $radiologyFile));
    $response->assertSuccessful();
    $response->assertHeader('Content-Disposition', 'inline; filename="report.pdf"');
});
