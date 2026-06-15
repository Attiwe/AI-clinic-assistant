<?php

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientImport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    Storage::fake('local');
});

it('shows the import view and history', function () {
    PatientImport::create([
        'batch_uuid' => 'test-uuid-1',
        'doctor_id' => $this->doctor->id,
        'original_filename' => 'patients.csv',
        'stored_filepath' => 'imports/test.csv',
        'file_size_bytes' => 1024,
        'total_rows' => 10,
        'imported_count' => 8,
        'skipped_count' => 1,
        'failed_count' => 1,
        'duplicate_count' => 1,
        'status' => 'completed',
    ]);

    $this->get(route('patients.import'))
        ->assertSuccessful()
        ->assertSee('patients.csv')
        ->assertSee('8')
        ->assertSee('مكتمل');
});

it('downloads the import excel template', function () {
    $this->get(route('patients.import.template'))
        ->assertSuccessful()
        ->assertHeader('Content-Disposition', 'attachment; filename=patients_import_template.xlsx');
});

it('uploads file and returns headers with auto-mapping', function () {
    $csvContent = "اسم المريض,رقم الموبايل,العمر\nأحمد,01012345678,30\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $response = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])
        ->assertSuccessful()
        ->assertJson([
            'success' => true,
        ]);

    $data = $response->json();
    expect($data['headers'])->toContain('اسم المريض', 'رقم الموبايل', 'العمر')
        ->and($data['detected_mapping']['name'])->toBe('اسم المريض')
        ->and($data['detected_mapping']['phone'])->toBe('رقم الموبايل')
        ->and($data['detected_mapping']['age'])->toBe('العمر');
});

it('generates preview for the mapped file', function () {
    $csvContent = "الاسم,الهاتف,العمر\nأحمد علي,01012345678,30\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $uploadResponse = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])->json();

    $batchUuid = $uploadResponse['batch_uuid'];

    $this->postJson(route('patients.import.preview'), [
        'batch_uuid' => $batchUuid,
        'mapping' => [
            'name' => 'الاسم',
            'phone' => 'الهاتف',
            'age' => 'العمر',
        ],
    ])
        ->assertSuccessful()
        ->assertJsonFragment([
            'total_rows' => 1,
            'valid_count' => 1,
            'duplicate_count' => 0,
            'failed_count' => 0,
        ]);
});

it('imports mapped records into the database successfully', function () {
    $csvContent = "الاسم,الهاتف,العمر,الأمراض المزمنة\nأحمد علي,01012345678,30,السكري\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $uploadResponse = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])->json();

    $batchUuid = $uploadResponse['batch_uuid'];

    $this->postJson(route('patients.import.confirm'), [
        'batch_uuid' => $batchUuid,
        'mapping' => [
            'name' => 'الاسم',
            'phone' => 'الهاتف',
            'age' => 'العمر',
            'chronic_diseases' => 'الأمراض المزمنة',
        ],
        'duplicate_strategy' => 'skip',
        'normalize_phones' => true,
    ])
        ->assertSuccessful()
        ->assertJsonFragment([
            'success' => true,
            'async' => false,
        ]);

    $this->assertDatabaseHas('patients', [
        'name' => 'أحمد علي',
        'phone' => '01012345678',
        'age' => 30,
        'doctor_id' => $this->doctor->id,
    ]);

    $patient = Patient::where('phone', '01012345678')->first();
    $this->assertDatabaseHas('patient_conditions', [
        'patient_id' => $patient->id,
        'type' => 'chronic_disease',
        'value' => 'السكري',
    ]);
});

it('handles duplicate strategy correctly by skipping duplicates', function () {
    // Create an existing patient
    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'أحمد علي',
        'phone' => '01012345678',
        'age' => 30,
    ]);

    $csvContent = "الاسم,الهاتف,العمر\nأحمد علي,01012345678,35\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $uploadResponse = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])->json();

    $batchUuid = $uploadResponse['batch_uuid'];

    $this->postJson(route('patients.import.confirm'), [
        'batch_uuid' => $batchUuid,
        'mapping' => [
            'name' => 'الاسم',
            'phone' => 'الهاتف',
            'age' => 'العمر',
        ],
        'duplicate_strategy' => 'skip',
        'normalize_phones' => true,
    ])
        ->assertSuccessful();

    $patient = Patient::where('phone', '01012345678')->first();
    expect($patient->age)->not->toBe(35);
});

it('filters patient list by imported status', function () {
    $import = PatientImport::create([
        'batch_uuid' => 'test-uuid-9',
        'doctor_id' => $this->doctor->id,
        'original_filename' => 'patients.csv',
        'stored_filepath' => 'imports/test.csv',
        'file_size_bytes' => 1024,
        'total_rows' => 1,
        'status' => 'completed',
    ]);

    $importedPatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'جمال المستورد',
        'patient_import_id' => $import->id,
    ]);

    $regularPatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'أحمد العادي',
        'patient_import_id' => null,
    ]);

    $this->get(route('patients.index', ['filter' => 'imported']))
        ->assertSuccessful()
        ->assertSee('جمال المستورد')
        ->assertDontSee('أحمد العادي');
});

it('returns preview rows with standard field names for valid and duplicate rows', function () {
    // Create existing patient to trigger duplicate detection
    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'مريض موجود',
        'phone' => '01099999999',
    ]);

    $csvContent = "الاسم,الهاتف,العمر\nأحمد الجديد,01012345678,25\nمريض موجود,01099999999,30\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $uploadResponse = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])->json();

    $batchUuid = $uploadResponse['batch_uuid'];

    $response = $this->postJson(route('patients.import.preview'), [
        'batch_uuid' => $batchUuid,
        'mapping' => [
            'name' => 'الاسم',
            'phone' => 'الهاتف',
            'age' => 'العمر',
        ],
    ])->assertSuccessful()->json();

    // valid_rows should contain standard field names
    expect($response['valid_rows'])->toHaveCount(1)
        ->and($response['valid_rows'][0])->toHaveKeys(['rowNumber', 'name', 'phone', 'age', 'birthDate', 'nationalId'])
        ->and($response['valid_rows'][0]['name'])->toBe('أحمد الجديد')
        ->and($response['valid_rows'][0]['phone'])->toBe('01012345678');

    // duplicate_rows should also contain standard field names
    expect($response['duplicate_rows'])->toHaveCount(1)
        ->and($response['duplicate_rows'][0])->toHaveKeys(['rowNumber', 'name', 'phone'])
        ->and($response['duplicate_rows'][0]['name'])->toBe('مريض موجود');
});

it('correctly counts non-empty rows and skips blank rows', function () {
    // CSV with 3 data rows and 1 blank row at the end
    $csvContent = "الاسم,الهاتف\nأحمد,01011111111\nمحمد,01022222222\nعلي,01033333333\n\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $response = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])->json();

    $batchUuid = $response['batch_uuid'];

    // Preview should show total_rows = 3 (not 4 with the blank row)
    $previewResponse = $this->postJson(route('patients.import.preview'), [
        'batch_uuid' => $batchUuid,
        'mapping' => [
            'name' => 'الاسم',
            'phone' => 'الهاتف',
        ],
    ])->assertSuccessful()->json();

    expect($previewResponse['total_rows'])->toBe(3);
});

it('saves unmapped columns to extra_data JSON and optionally to notes', function () {
    $csvContent = "الاسم,الهاتف,عمل المريض,الحالة الاجتماعية\nأحمد الجديد,01012345678,مهندس,متزوج\n";
    $file = UploadedFile::fake()->createWithContent('patients.csv', $csvContent);

    $uploadResponse = $this->post(route('patients.import.upload'), [
        'file' => $file,
    ])->json();

    $batchUuid = $uploadResponse['batch_uuid'];

    $this->postJson(route('patients.import.confirm'), [
        'batch_uuid' => $batchUuid,
        'mapping' => [
            'name' => 'الاسم',
            'phone' => 'الهاتف',
            // 'عمل المريض' and 'الحالة الاجتماعية' are unmapped
        ],
        'duplicate_strategy' => 'skip',
        'normalize_phones' => true,
        'save_unmapped_to_notes' => true,
    ])->assertSuccessful();

    $patient = Patient::where('phone', '01012345678')->first();
    expect($patient)->not->toBeNull();

    // extra_data must contain ALL unmapped columns as structured JSON
    expect($patient->extra_data)->toBeArray()
        ->and($patient->extra_data)->toHaveKey('عمل المريض', 'مهندس')
        ->and($patient->extra_data)->toHaveKey('الحالة الاجتماعية', 'متزوج');

    // notes should also contain the unmapped data (save_unmapped_to_notes = true)
    expect($patient->notes)->toContain('عمل المريض')
        ->and($patient->notes)->toContain('مهندس');
});
