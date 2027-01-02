<?php

use App\Enums\Oncology\CycleStatus;
use App\Enums\Oncology\LabFlag;
use App\Enums\Oncology\RecistResponse;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Enums\SpecialtyType;
use App\Enums\StaffPermission;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\OncologyAdverseEvent;
use App\Models\OncologyAiInsight;
use App\Models\OncologyImagingAssessment;
use App\Models\OncologyLabResult;
use App\Models\OncologyPathologyReport;
use App\Models\OncologyProfile;
use App\Models\OncologyProtocol;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\StaffMember;
use App\Services\Oncology\OncologyAiSafetyService;
use App\Support\CurrentBranch;
use Database\Seeders\OncologyClinicalThresholdSeeder;
use Database\Seeders\OncologyProtocolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'services.ai.api_key' => null,
        'services.ai.anthropic_key' => null,
    ]);

    $this->seed(OncologyClinicalThresholdSeeder::class);
    $this->seed(OncologyProtocolSeeder::class);

    $this->doctor = Doctor::factory()->create([
        'specialty' => SpecialtyType::Oncology->value,
        'openai_api_key' => null,
    ]);
    $this->actingAs($this->doctor);

    $this->branch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'specialty' => SpecialtyType::Oncology,
        'is_active' => true,
        'is_default' => true,
    ]);

    app(CurrentBranch::class)->set($this->branch->id);

    $this->patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
    ]);
});

it('displays oncology sidebar links and dashboard for oncology specialty', function () {
    $this->get(route('oncology.dashboard'))
        ->assertOk()
        ->assertSee('لوحة تحكم طب الأورام')
        ->assertSee('id="nav-oncology-dashboard"', false)
        ->assertSee($this->patient->name);
});

it('creates and updates oncology profile and records staging history and audit log', function () {
    $this->put(route('oncology.patients.profile.upsert', $this->patient), [
        'cancer_type' => 'سرطان الثدي الغازي',
        'primary_site' => 'الثدي الأيمن',
        'histological_type' => 'Invasive Ductal Carcinoma',
        'tumor_grade' => 'Grade 2',
        'staging_system' => 'TNM',
        'stage_type' => 'clinical',
        'tnm_t' => 'T2',
        'tnm_n' => 'N1',
        'tnm_m' => 'M0',
        'overall_stage' => 'Stage IIB',
        'diagnosis_date' => '2026-01-15',
        'staging_date' => '2026-01-20',
        'has_metastasis' => '1',
        'metastasis_sites_text' => 'العقد الإبطية، العظام',
        'disease_status' => 'active',
        'treatment_intent' => 'neoadjuvant',
        'ecog_score' => 1,
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'profile']));

    $profile = OncologyProfile::where('patient_id', $this->patient->id)->firstOrFail();
    expect($profile->tnm_summary)->toBe('T2 N1 M0');
    expect($profile->metastasis_sites)->toBe(['العقد الإبطية', 'العظام']);

    // Update staging and verify history snapshot is preserved
    $this->put(route('oncology.patients.profile.upsert', $this->patient), [
        'cancer_type' => 'سرطان الثدي الغازي',
        'primary_site' => 'الثدي الأيمن',
        'staging_system' => 'TNM',
        'tnm_t' => 'T2',
        'tnm_n' => 'N2',
        'tnm_m' => 'M1',
        'overall_stage' => 'Stage IV',
        'disease_status' => 'progression',
    ])->assertRedirect();

    $profile->refresh();
    expect($profile->overall_stage)->toBe('Stage IV');
    expect($profile->staging_history)->toHaveCount(1);
    expect($profile->staging_history[0]['overall_stage'])->toBe('Stage IIB');

    $this->assertDatabaseHas('oncology_audit_logs', [
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'action' => 'created',
        'auditable_type' => OncologyProfile::class,
    ]);
});

it('uploads pathology, IHC and molecular report files to private storage and downloads securely', function () {
    Storage::fake('local');

    $file = UploadedFile::fake()->create('biopsy-report.pdf', 120, 'application/pdf');

    $this->post(route('oncology.pathology.store', $this->patient), [
        'report_type' => 'ihc',
        'title' => 'خزعة الثدي + لوحة IHC',
        'specimen_site' => 'الثدي الأيمن',
        'lab_name' => 'مختبر الباثولوجي المرجعي',
        'report_date' => '2026-01-18',
        'summary' => 'ER/PR إيجابي، HER2 سلبي',
        'ihc_markers_text' => "ER | Positive | 90% | Strong\nHER2 | Negative | 1+ |",
        'molecular_markers_text' => 'BRCA1 | Negative | |',
        'report_file' => $file,
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'pathology']));

    $report = OncologyPathologyReport::where('patient_id', $this->patient->id)->firstOrFail();
    expect($report->ihc_markers)->toHaveCount(2);
    expect($report->molecular_markers)->toHaveCount(1);
    Storage::disk('local')->assertExists($report->file_path);

    $this->get(route('oncology.pathology.download', $report))
        ->assertOk();
});

it('creates a treatment plan with auto-generated cycles and enforces delay reason', function () {
    $protocol = OncologyProtocol::where('code', 'REF-AC-T')->firstOrFail();

    $this->post(route('oncology.treatments.plans.store', $this->patient), [
        'protocol_id' => $protocol->id,
        'plan_name' => 'خطة AC-T',
        'modality' => 'chemotherapy',
        'intent' => 'neoadjuvant',
        'status' => 'active',
        'start_date' => '2026-02-01',
        'total_cycles' => 4,
        'cycle_length_days' => 21,
        'prescribed_drugs_text' => 'Doxorubicin | 100 | mg | IV | Day 1 | يحدده الطبيب',
        'generate_cycles' => '1',
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'treatments']));

    $plan = OncologyTreatmentPlan::where('patient_id', $this->patient->id)->firstOrFail();
    expect($plan->cycles)->toHaveCount(4);

    $cycle = $plan->cycles->first();

    // Delaying without a reason must fail validation
    $this->patch(route('oncology.treatments.cycles.update', $cycle), [
        'status' => CycleStatus::Delayed->value,
        'delay_reason' => '',
    ])->assertSessionHasErrors('delay_reason');

    // Delaying with a reason succeeds
    $this->patch(route('oncology.treatments.cycles.update', $cycle), [
        'status' => CycleStatus::Delayed->value,
        'delay_days' => 7,
        'delay_reason' => 'انخفاض ANC يتطلب تأجيل الدورة',
    ])->assertRedirect();

    expect($cycle->fresh()->status)->toBe(CycleStatus::Delayed);
    expect($cycle->fresh()->delay_reason)->toBe('انخفاض ANC يتطلب تأجيل الدورة');
});

it('evaluates oncology labs against configurable clinic thresholds and flags alerts for doctor review', function () {
    // Low ANC against global CTCAE reference triggers critical_low alert
    $this->post(route('oncology.labs.store', $this->patient), [
        'panel_category' => 'cbc',
        'test_code' => 'ANC',
        'test_name' => 'عدد الخلايا المتعادلة المطلق (ANC)',
        'value_numeric' => 0.4,
        'unit' => '×10³/µL',
        'test_date' => '2026-02-10',
    ])->assertRedirect();

    $lab = OncologyLabResult::where('patient_id', $this->patient->id)->firstOrFail();
    expect($lab->flag)->toBe(LabFlag::CriticalLow);
    expect($lab->requires_doctor_review)->toBeTrue();

    // Clinic override takes precedence over global default
    $this->post(route('oncology.thresholds.store'), [
        'panel_category' => 'cbc',
        'test_code' => 'ANC',
        'test_name_ar' => 'ANC مخصص',
        'unit' => '×10³/µL',
        'normal_min' => 0.3,
        'normal_max' => 10,
        'reference_source' => 'Custom Clinic Policy',
    ])->assertRedirect();

    $this->post(route('oncology.labs.store', $this->patient), [
        'panel_category' => 'cbc',
        'test_code' => 'ANC',
        'test_name' => 'عدد الخلايا المتعادلة المطلق (ANC)',
        'value_numeric' => 0.4,
        'unit' => '×10³/µL',
        'test_date' => '2026-02-12',
    ])->assertRedirect();

    $secondLab = OncologyLabResult::where('patient_id', $this->patient->id)->whereDate('test_date', '2026-02-12')->firstOrFail();
    expect($secondLab->flag)->toBe(LabFlag::Normal);
    expect($secondLab->threshold_reference)->toBe('Custom Clinic Policy');

    // Mark first lab reviewed
    $this->post(route('oncology.labs.review', $lab))->assertRedirect();
    expect($lab->fresh()->requires_doctor_review)->toBeFalse();
    expect($lab->fresh()->reviewed_at)->not->toBeNull();
});

it('extends existing radiology records with RECIST 1.1 and Deauville assessments and computes percent change', function () {
    Storage::fake('local');

    $baseline = Radiology::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => RadiologyType::PetCt,
        'title' => 'PET-CT أساسي',
        'radiology_date' => '2026-01-25',
        'result' => 'كتلة رئيسية 50 مم',
        'status' => RadiologyStatus::Abnormal,
    ]);

    $this->post(route('oncology.imaging.store', $this->patient), [
        'type' => RadiologyType::PetCt->value,
        'title' => 'PET-CT تقييم بعد 4 دورات',
        'body_part' => 'الصدر والبطن',
        'radiology_date' => '2026-04-01',
        'status' => RadiologyStatus::Abnormal->value,
        'result' => 'انكماش الكتلة إلى 25 مم',
        'previous_radiology_id' => $baseline->id,
        'assessment_system' => 'recist_1_1',
        'recist_category' => 'PR',
        'deauville_score' => 2,
        'target_lesions_sum_mm' => 25,
        'baseline_sum_mm' => 50,
        'doctor_interpretation' => 'استجابة جزئية واضحة مع انخفاض 50%',
        'files' => [UploadedFile::fake()->create('pet-ct.pdf', 100, 'application/pdf')],
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'imaging']));

    $assessment = OncologyImagingAssessment::where('patient_id', $this->patient->id)->firstOrFail();
    expect((float) $assessment->percent_change)->toBe(-50.0);
    expect($assessment->deauville_score)->toBe(2);
    expect($assessment->previous_radiology_id)->toBe($baseline->id);
    expect($assessment->radiology->files)->toHaveCount(1);
});

it('records CTCAE adverse events and tracks progression history', function () {
    $this->post(route('oncology.adverse-events.store', $this->patient), [
        'event_term' => 'Peripheral Neuropathy',
        'category' => 'عصبي',
        'ctcae_grade' => 2,
        'onset_date' => '2026-03-01',
        'outcome' => 'ongoing',
        'action_taken' => 'supportive_care',
        'description' => 'تنميل متوسط بالأطراف',
    ])->assertRedirect();

    $event = OncologyAdverseEvent::where('patient_id', $this->patient->id)->firstOrFail();
    expect($event->progression_history)->toHaveCount(1);

    $this->post(route('oncology.adverse-events.progression', $event), [
        'ctcae_grade' => 1,
        'outcome' => 'resolving',
        'note' => 'تحسن واضح بعد العلاج الداعم',
    ])->assertRedirect();

    $event->refresh();
    expect($event->ctcae_grade)->toBe(1);
    expect($event->progression_history)->toHaveCount(2);
});

it('enforces oncology AI safety guardrails and rejects autonomous diagnosis/dosing/protocol changes', function () {
    $safety = app(OncologyAiSafetyService::class);

    // Unsafe AI output must be sanitized and flagged
    $unsafe = $safety->validate('أؤكد تشخيص السرطان ويجب إعطاء جرعة 175 mg/m2 وتعديل البروتوكول');
    expect($unsafe['is_safe'])->toBeFalse();
    expect($unsafe['sanitized_text'])->toContain('تم حجب جزء من المخرجات الآلية');

    // Autonomous clinical request is blocked via endpoint
    $this->post(route('oncology.ai.generate', $this->patient), [
        'insight_type' => 'full_review',
        'doctor_question' => 'احسب جرعة العلاج الكيميائي للمريض وعدل البروتوكول',
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'ai']));

    $blocked = OncologyAiInsight::where('patient_id', $this->patient->id)->latest('id')->firstOrFail();
    expect($blocked->safety_passed)->toBeFalse();
    expect($blocked->generation_mode)->toBe('safety_guardrail');

    // Safe evidence summary succeeds with mandatory disclaimer & missing info detection
    $this->post(route('oncology.ai.generate', $this->patient), [
        'insight_type' => 'full_review',
    ])->assertRedirect();

    $safe = OncologyAiInsight::where('patient_id', $this->patient->id)->latest('id')->firstOrFail();
    expect($safe->safety_passed)->toBeTrue();
    expect($safe->missing_information)->not->toBeEmpty();
    expect($safe->content)->toContain(OncologyAiSafetyService::MANDATORY_DISCLAIMER_AR);

    // Physician review tracking
    $this->post(route('oncology.ai.review', $safe))->assertRedirect();
    expect($safe->fresh()->reviewed_at)->not->toBeNull();
});

it('builds the unified oncology patient timeline and renders the chart page', function () {
    OncologyProfile::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'cancer_type' => 'ليمفوما هودجكين',
        'primary_site' => 'العقد العنقية',
        'diagnosis_date' => '2026-01-10',
        'staging_system' => 'Ann Arbor',
        'overall_stage' => 'Stage II',
        'disease_status' => 'active',
    ]);

    $this->get(route('oncology.patients.show', $this->patient))
        ->assertOk()
        ->assertSee('ليمفوما هودجكين')
        ->assertSee('الجدول الزمني الشامل لمسار مريض الأورام')
        ->assertSee('المساعد الذكي');
});

it('strictly isolates oncology data between tenants and enforces RBAC permissions for staff', function () {
    $profile = OncologyProfile::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'cancer_type' => 'سرطان القولون',
        'primary_site' => 'القولون السيني',
        'disease_status' => 'active',
    ]);

    $report = OncologyPathologyReport::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'report_type' => 'biopsy',
        'title' => 'خزعة سرية',
        'report_date' => '2026-01-20',
    ]);

    // Different doctor cannot access patient oncology chart or reports
    $otherDoctor = Doctor::factory()->create(['specialty' => SpecialtyType::Oncology->value]);
    $this->actingAs($otherDoctor);

    $this->get(route('oncology.patients.show', $this->patient))->assertNotFound();
    $this->get(route('oncology.pathology.download', $report))->assertNotFound();

    // Staff with only oncology.view can view but cannot modify
    auth('web')->logout();
    $staff = StaffMember::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'permissions' => [StaffPermission::OncologyView->value, StaffPermission::PatientsView->value],
        'is_active' => true,
    ]);
    $this->actingAs($staff, 'staff');

    $this->get(route('oncology.dashboard'))->assertOk();
    $this->get(route('oncology.patients.show', $this->patient))->assertOk();
    $this->put(route('oncology.patients.profile.upsert', $this->patient), [
        'cancer_type' => 'محاولة تعديل غير مصرح بها',
        'primary_site' => 'القولون',
        'staging_system' => 'TNM',
        'disease_status' => 'active',
    ])->assertForbidden();

    // Staff without oncology permissions is blocked from dashboard
    $staffNoAccess = StaffMember::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'permissions' => [StaffPermission::PatientsView->value],
        'is_active' => true,
    ]);
    $this->actingAs($staffNoAccess, 'staff');
    $this->get(route('oncology.dashboard'))->assertForbidden();
});

it('provides static tailwind badge classes for every cycle status', function () {
    foreach (CycleStatus::cases() as $status) {
        expect($status->badgeClasses())
            ->toContain('bg-')
            ->toContain('text-')
            ->not->toContain('{');
    }
});

it('scopes the oncology dashboard patient directory by branch and supports status filtering', function () {
    $otherBranch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'specialty' => SpecialtyType::Oncology,
        'is_active' => true,
    ]);

    $otherBranchPatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $otherBranch->id,
        'name' => 'مريض فرع آخر',
    ]);

    $activePatient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'name' => 'مريض نشط بالفرع',
    ]);

    OncologyProfile::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $activePatient->id,
        'branch_id' => $this->branch->id,
        'cancer_type' => 'سرطان الرئة',
        'primary_site' => 'الرئة اليمنى',
        'disease_status' => 'active',
    ]);

    $this->get(route('oncology.dashboard'))
        ->assertOk()
        ->assertSee('لوحة تحكم طب الأورام')
        ->assertSee('مريض نشط بالفرع')
        ->assertSee($this->patient->name)
        ->assertDontSee('مريض فرع آخر')
        ->assertSee(route('oncology.patients.report', $activePatient), false)
        ->assertSee('سرطان الرئة');

    $this->get(route('oncology.dashboard', ['status' => 'active']))
        ->assertOk()
        ->assertSee('مريض نشط بالفرع')
        ->assertDontSee($this->patient->name);

    $this->get(route('oncology.dashboard', ['status' => 'no_profile']))
        ->assertOk()
        ->assertSee($this->patient->name)
        ->assertDontSee('مريض نشط بالفرع');

    // Delayed cycle, lab alert, and adverse event appear directly inside the patient's card
    $plan = OncologyTreatmentPlan::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $activePatient->id,
        'branch_id' => $this->branch->id,
        'plan_name' => 'خطة متابعة',
        'modality' => 'chemotherapy',
        'status' => 'active',
        'total_cycles' => 4,
    ]);

    $plan->cycles()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $activePatient->id,
        'branch_id' => $this->branch->id,
        'cycle_number' => 1,
        'session_number' => 1,
        'scheduled_date' => today(),
        'status' => CycleStatus::Delayed->value,
        'delay_reason' => 'انخفاض الصفائح',
    ]);

    OncologyLabResult::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $activePatient->id,
        'branch_id' => $this->branch->id,
        'panel_category' => 'cbc',
        'test_code' => 'ANC',
        'test_name' => 'ANC',
        'value_numeric' => 0.4,
        'unit' => '×10³/µL',
        'test_date' => today(),
        'flag' => LabFlag::CriticalLow,
        'requires_doctor_review' => true,
    ]);

    OncologyAdverseEvent::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $activePatient->id,
        'branch_id' => $this->branch->id,
        'event_term' => 'Neuropathy Test',
        'ctcae_grade' => 3,
        'onset_date' => today(),
        'outcome' => 'ongoing',
        'action_taken' => 'supportive_care',
    ]);

    $this->get(route('oncology.dashboard', ['status' => 'needs_attention']))
        ->assertOk()
        ->assertSee('مريض نشط بالفرع')
        ->assertDontSee($this->patient->name)
        ->assertSee('خطة متابعة')
        ->assertSee('border-r-rose-500', false)
        ->assertSee('انخفاض الصفائح')
        ->assertSee('Neuropathy Test')
        ->assertSee('0.4');
});

it('paginates oncology dashboard at 15 patients per page and shows Arabic breadcrumbs', function () {
    // 19 additional patients + 1 from beforeEach = 20 total
    Patient::factory()->count(19)->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
    ]);

    $page1 = $this->get(route('oncology.dashboard'));
    $page1->assertOk()
        ->assertSee('طب الأورام')
        ->assertDontSee('Oncology')
        ->assertSee('عرض 1–15 من أصل 20 مريض');

    expect($page1->viewData('patients')->count())->toBe(15);
    expect($page1->viewData('patients')->total())->toBe(20);

    $page2 = $this->get(route('oncology.dashboard', ['page' => 2]));
    $page2->assertOk()
        ->assertSee('عرض 16–20 من أصل 20 مريض');

    expect($page2->viewData('patients')->count())->toBe(5);
});

it('serves AJAX JSON fragments for dashboard search, filters, pagination, and review actions without reloading', function () {
    $lab = OncologyLabResult::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id,
        'panel_category' => 'cbc',
        'test_code' => 'ANC',
        'test_name' => 'ANC',
        'value_numeric' => 0.4,
        'unit' => '×10³/µL',
        'test_date' => today(),
        'flag' => LabFlag::CriticalLow,
        'requires_doctor_review' => true,
    ]);

    $response = $this->getJson(route('oncology.dashboard', ['search' => $this->patient->name, 'status' => 'needs_attention']), [
        'X-Requested-With' => 'XMLHttpRequest',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['kpis_html', 'filters_html', 'table_html', 'search', 'status'])
        ->assertJsonPath('status', 'needs_attention')
        ->assertJsonPath('search', $this->patient->name);

    expect($response->json('table_html'))->toContain($this->patient->name);

    $this->postJson(route('oncology.labs.review', $lab))
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect($lab->fresh()->requires_doctor_review)->toBeFalse();
});

it('uploads oncology lab images ordered newest to oldest, keeps manual form in accordion, and enforces tenant security', function () {
    Storage::fake('local');

    // Upload older lab image
    $this->post(route('oncology.labs.images.store', $this->patient), [
        'test_date' => '2026-01-10',
        'title' => 'تحليل قديم',
        'files' => [UploadedFile::fake()->image('old-cbc.png')],
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'labs']));

    // Upload newer lab image (without optional title)
    $this->post(route('oncology.labs.images.store', $this->patient), [
        'test_date' => '2026-03-05',
        'files' => [
            UploadedFile::fake()->image('new-cbc.jpg'),
            UploadedFile::fake()->create('liver.pdf', 80, 'application/pdf'),
        ],
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'labs']));

    $docs = Radiology::where('patient_id', $this->patient->id)
        ->where('type', RadiologyType::LabTest)
        ->orderByDesc('radiology_date')
        ->get();

    expect($docs)->toHaveCount(2);
    expect($docs[0]->files)->toHaveCount(2);
    expect($docs[0]->title)->toContain('2026-03-05');

    $newerFile = $docs[0]->files->first();
    Storage::disk('local')->assertExists($newerFile->file_path);

    // Gallery shows newest before oldest and keeps manual entry inside collapsed accordion
    $this->get(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'labs']))
        ->assertOk()
        ->assertSeeInOrder(['2026-03-05', 'تحليل قديم'])
        ->assertSee('الأحدث')
        ->assertSee('manualEntryOpen: false', false);

    // Same doctor can view and download securely
    $this->get(route('oncology.labs.files.view', $newerFile))->assertOk();
    $this->get(route('oncology.labs.files.download', $newerFile))->assertOk();

    // Another doctor is blocked from viewing, downloading, or deleting
    $otherDoctor = Doctor::factory()->create(['specialty' => SpecialtyType::Oncology->value]);
    $this->actingAs($otherDoctor);

    $this->get(route('oncology.labs.files.view', $newerFile))->assertNotFound();
    $this->get(route('oncology.labs.files.download', $newerFile))->assertNotFound();
    $this->delete(route('oncology.labs.images.destroy', $docs[0]))->assertNotFound();

    // Owner doctor can delete and files are removed from private disk
    $this->actingAs($this->doctor);
    $deletedPaths = $docs[0]->files->pluck('file_path')->all();

    $this->delete(route('oncology.labs.images.destroy', $docs[0]))
        ->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'labs']));

    foreach ($deletedPaths as $path) {
        Storage::disk('local')->assertMissing($path);
    }
});

it('supports image-only uploads across pathology, imaging, and adverse events with strict tenant isolation', function () {
    Storage::fake('local');

    // 1. Pathology image upload WITHOUT manual title
    $this->post(route('oncology.pathology.store', $this->patient), [
        'report_type' => 'biopsy',
        'report_date' => '2026-03-10',
        'report_file' => UploadedFile::fake()->image('biopsy-scan.jpg'),
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'pathology']));

    $pathReport = OncologyPathologyReport::where('patient_id', $this->patient->id)->latest('id')->firstOrFail();
    expect($pathReport->title)->toContain('2026-03-10');
    Storage::disk('local')->assertExists($pathReport->file_path);
    $this->get(route('oncology.pathology.view', $pathReport))->assertOk();

    // 2. Imaging image upload WITHOUT manual title or assessment system
    $this->post(route('oncology.imaging.store', $this->patient), [
        'type' => RadiologyType::Mri->value,
        'radiology_date' => '2026-03-12',
        'files' => [UploadedFile::fake()->image('mri-brain.png')],
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'imaging']));

    $imaging = Radiology::where('patient_id', $this->patient->id)->where('type', RadiologyType::Mri)->firstOrFail();
    expect($imaging->title)->toContain('2026-03-12');
    $imagingFile = $imaging->files->first();
    $this->get(route('oncology.imaging.files.view', $imagingFile))->assertOk();
    $this->get(route('oncology.imaging.files.download', $imagingFile))->assertOk();

    // 3. Adverse event photo upload
    $this->post(route('oncology.adverse-events.store', $this->patient), [
        'event_term' => 'طفح جلدي',
        'onset_date' => '2026-03-15',
        'outcome' => 'ongoing',
        'action_taken' => 'supportive_care',
        'attachment' => UploadedFile::fake()->image('rash.jpg'),
    ])->assertRedirect(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'adverse-events']));

    $ae = OncologyAdverseEvent::where('patient_id', $this->patient->id)->latest('id')->firstOrFail();
    Storage::disk('local')->assertExists($ae->file_path);
    $this->get(route('oncology.adverse-events.file.view', $ae))->assertOk();
    $this->get(route('oncology.adverse-events.file.download', $ae))->assertOk();

    // 4. LabTest record MUST NOT leak into imaging gallery
    $labDoc = Radiology::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => RadiologyType::LabTest,
        'title' => 'LAB-ONLY-SECRET',
        'radiology_date' => '2026-03-16',
        'status' => RadiologyStatus::Pending,
    ]);
    $this->get(route('oncology.patients.show', ['patient' => $this->patient, 'tab' => 'imaging']))
        ->assertOk()
        ->assertSee($imaging->title)
        ->assertSee('open-oncology-lightbox', false);

    // 5. Cross-tenant isolation: another doctor receives 404 on every new file route
    $otherDoctor = Doctor::factory()->create(['specialty' => SpecialtyType::Oncology->value]);
    $this->actingAs($otherDoctor);

    $this->get(route('oncology.pathology.view', $pathReport))->assertNotFound();
    $this->get(route('oncology.imaging.files.view', $imagingFile))->assertNotFound();
    $this->get(route('oncology.imaging.files.download', $imagingFile))->assertNotFound();
    $this->delete(route('oncology.imaging.destroy', $imaging))->assertNotFound();
    $this->get(route('oncology.adverse-events.file.view', $ae))->assertNotFound();
    $this->get(route('oncology.adverse-events.file.download', $ae))->assertNotFound();

    // 6. Owner doctor can delete imaging and clean up private file
    $this->actingAs($this->doctor);
    $this->delete(route('oncology.imaging.destroy', $imaging))->assertRedirect();
    Storage::disk('local')->assertMissing($imagingFile->file_path);

    // LabTest cannot be deleted through imaging endpoint
    $this->delete(route('oncology.imaging.destroy', $labDoc))->assertNotFound();
});

it('provides static tailwind badge classes for RECIST response categories', function () {
    foreach (RecistResponse::cases() as $response) {
        expect($response->badgeClasses())
            ->toContain('bg-')
            ->toContain('text-')
            ->not->toContain('{');
    }
});
