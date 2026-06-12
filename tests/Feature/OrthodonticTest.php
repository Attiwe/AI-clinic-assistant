<?php

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\OrthodonticPhoto;
use App\Models\OrthodonticSession;
use App\Models\Patient;
use App\Support\CurrentBranch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);

    $this->branch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'specialty' => 'dental',
    ]);

    app(CurrentBranch::class)->set($this->branch->id);

    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('shows the orthodontics dashboard', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'status' => 'active',
        'total_amount' => 10000.00,
        'paid_amount' => 3000.00,
    ]);

    $this->get(route('ortho.dashboard'))
        ->assertSuccessful()
        ->assertSee('لوحة تحكم تقويم الأسنان')
        ->assertSee('7,000.00'); // Outstanding amount
});

it('lists orthodontic cases', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
    ]);

    $this->get(route('ortho.cases.index'))
        ->assertSuccessful()
        ->assertSee($this->patient->name);
});

it('shows orthodontic case details', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
    ]);

    $this->get(route('ortho.cases.show', $case))
        ->assertSuccessful()
        ->assertSee($this->patient->name);
});

it('stores a new orthodontic case and down payment', function () {
    $caseData = [
        'patient_id' => $this->patient->id,
        'brace_type' => 'ceramic',
        'status' => 'active',
        'start_date' => now()->format('Y-m-d'),
        'estimated_duration_months' => 18,
        'total_amount' => 15000.00,
        'paid_amount' => 5000.00,
        'notes' => 'خطة علاج سيراميك كاملة',
    ];

    $response = $this->post(route('ortho.cases.store'), $caseData);

    $case = OrthodonticCase::where('patient_id', $this->patient->id)->first();
    expect($case)->not->toBeNull();
    expect((float) $case->paid_amount)->toBe(5000.0);

    $response->assertRedirect(route('ortho.cases.show', $case));

    $this->assertDatabaseHas('orthodontic_cases', [
        'patient_id' => $this->patient->id,
        'total_amount' => 15000.00,
    ]);

    $this->assertDatabaseHas('orthodontic_payments', [
        'orthodontic_case_id' => $case->id,
        'amount' => 5000.00,
        'status' => 'paid',
        'notes' => 'دفعة مقدمة عند فتح الحالة',
    ]);
});

it('generates installment schedule', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'total_amount' => 10000.00,
        'paid_amount' => 2000.00,
    ]);

    // Outstanding remaining is 8000
    // Generate installments of 2000 each -> should make 4 installments
    $this->post(route('ortho.cases.generate-installments', $case), [
        'installment_amount' => 2000.00,
        'start_date' => now()->format('Y-m-d'),
    ])->assertRedirect();

    $pendingCount = OrthodonticPayment::where('orthodontic_case_id', $case->id)
        ->where('status', 'pending')
        ->count();

    expect($pendingCount)->toBe(4);
});

it('stores a session and increments session number', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
    ]);

    $this->post(route('ortho.sessions.store', $case), [
        'session_date' => now()->format('Y-m-d'),
        'adjustments_made' => 'تعديل السلك',
        'doctor_notes' => 'ملاحظات',
    ])->assertRedirect();

    $session = OrthodonticSession::where('orthodontic_case_id', $case->id)->first();
    expect($session)->not->toBeNull();
    expect($session->session_number)->toBe(1);
});

it('stores a payment and updates paid amount', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'total_amount' => 10000.00,
        'paid_amount' => 0.00,
    ]);

    $this->post(route('ortho.payments.store', $case), [
        'amount' => 3000.00,
        'payment_date' => now()->format('Y-m-d'),
        'payment_method' => 'card',
        'notes' => 'سداد قسط',
    ])->assertRedirect();

    $case->refresh();
    expect((float) $case->paid_amount)->toBe(3000.0);
});

it('marks pending installment as paid and updates paid amount', function () {
    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'total_amount' => 10000.00,
        'paid_amount' => 0.00,
    ]);

    $payment = OrthodonticPayment::create([
        'orthodontic_case_id' => $case->id,
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'amount' => 1500.00,
        'status' => 'pending',
        'due_date' => now()->format('Y-m-d'),
    ]);

    $this->post(route('ortho.payments.pay', [$case, $payment]), [
        'payment_date' => now()->format('Y-m-d'),
        'payment_method' => 'cash',
    ])->assertRedirect();

    $case->refresh();
    expect((float) $case->paid_amount)->toBe(1500.0);
    expect($payment->fresh()->status)->toBe('paid');
});

it('uploads progress photo successfully', function () {
    Storage::fake('public');

    $case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
    ]);

    $file = UploadedFile::fake()->image('ortho_progress.jpg');

    $this->post(route('ortho.photos.store', $case), [
        'photo' => $file,
        'photo_type' => 'progress',
        'description' => 'صورة إطباق جانبي',
        'taken_at' => now()->format('Y-m-d'),
    ])->assertRedirect();

    $photo = OrthodonticPhoto::where('orthodontic_case_id', $case->id)->first();
    expect($photo)->not->toBeNull();
    expect($photo->photo_type)->toBe('progress');
    Storage::disk('public')->assertExists($photo->photo_path);
});

it('prevents another doctor from viewing a case', function () {
    $otherDoctor = Doctor::factory()->create();
    $otherCase = OrthodonticCase::factory()->create([
        'doctor_id' => $otherDoctor->id,
    ]);

    $this->get(route('ortho.cases.show', $otherCase))
        ->assertNotFound();
});
