<?php

use App\Models\Doctor;
use App\Models\Patient;
use App\Services\PatientPortalTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->tokenService = new PatientPortalTokenService;
    $this->token = $this->tokenService->generateToken($this->patient);
});

it('allows uploading up to 5 images', function () {
    $files = [];
    for ($i = 0; $i < 5; $i++) {
        $files[] = UploadedFile::fake()->image("xray_{$i}.png");
    }

    $response = $this->postJson(route('patient-portal.upload', $this->token), [
        'files' => $files,
        'type' => 'xray',
        'title' => 'أشعة صدر',
    ]);

    $response->assertSuccessful();
    $response->assertJson(['success' => true]);
});

it('rejects uploading more than 5 images', function () {
    $files = [];
    for ($i = 0; $i < 6; $i++) {
        $files[] = UploadedFile::fake()->image("xray_{$i}.png");
    }

    $response = $this->postJson(route('patient-portal.upload', $this->token), [
        'files' => $files,
        'type' => 'xray',
        'title' => 'أشعة صدر',
    ]);

    $response->assertStatus(422);
    $response->assertJsonFragment(['message' => 'الحد الأقصى للصور هو 5 صور.']);
});

it('allows uploading exactly 1 PDF', function () {
    $pdf = UploadedFile::fake()->create('report.pdf', 1024, 'application/pdf');

    $response = $this->postJson(route('patient-portal.upload', $this->token), [
        'files' => [$pdf],
        'type' => 'lab_test',
        'title' => 'تحليل دم',
    ]);

    $response->assertSuccessful();
    $response->assertJson(['success' => true]);
});

it('rejects uploading more than 1 PDF', function () {
    $pdfs = [
        UploadedFile::fake()->create('report1.pdf', 1024, 'application/pdf'),
        UploadedFile::fake()->create('report2.pdf', 1024, 'application/pdf'),
    ];

    $response = $this->postJson(route('patient-portal.upload', $this->token), [
        'files' => $pdfs,
        'type' => 'lab_test',
        'title' => 'تحليل دم',
    ]);

    $response->assertStatus(422);
    $response->assertJsonFragment(['message' => 'يمكنك رفع ملف PDF واحد فقط.']);
});

it('rejects mixing PDF and image files', function () {
    $files = [
        UploadedFile::fake()->image('xray.png'),
        UploadedFile::fake()->create('report.pdf', 1024, 'application/pdf'),
    ];

    $response = $this->postJson(route('patient-portal.upload', $this->token), [
        'files' => $files,
        'type' => 'xray',
        'title' => 'أشعة وتقرير',
    ]);

    $response->assertStatus(422);
    $response->assertJsonFragment(['message' => 'لا يمكن رفع صور و PDF معاً. ارفع إما صور (حتى 5) أو ملف PDF واحد فقط.']);
});
