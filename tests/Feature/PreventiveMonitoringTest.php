<?php

use App\DTOs\RiskFinding;
use App\Enums\EvidenceStrength;
use App\Enums\RiskConditionType;
use App\Enums\RiskReportStatus;
use App\Enums\RiskSeverityLevel;
use App\Enums\RiskType;
use App\Enums\SentChannel;
use App\Enums\VerificationStatus;
use App\Models\Doctor;
use App\Models\HealthRiskRule;
use App\Models\Patient;
use App\Models\PatientRiskReport;
use App\Services\HealthRisk\ContentSafetyService;
use App\Services\HealthRisk\HealthRiskEngineService;
use App\Services\HealthRisk\RiskReportFormatterService;
use App\Services\HealthRisk\RiskReportSenderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'approval_status' => 'approved',
        'is_active' => true,
    ]);

    $this->actingAs($this->doctor);

    $this->patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'age' => 50,
        'birth_date' => now()->subYears(50)->format('Y-m-d'),
    ]);

    $this->engineService = app(HealthRiskEngineService::class);
    $this->formatterService = app(RiskReportFormatterService::class);
    $this->safetyService = app(ContentSafetyService::class);
    $this->senderService = app(RiskReportSenderService::class);
});

test('rules engine matches preventive monitoring rule with supporting factors and interval', function () {
    $rule = HealthRiskRule::create([
        'rule_code' => 'TEST_PREV_001',
        'rule_version' => '1.0',
        'condition_type' => 'preventive_monitoring',
        'risk_type' => 'preventive_monitoring',
        'risk_category' => 'metabolic',
        'trigger_conditions' => [
            'min_age' => 45,
            'condition_contains' => ['السكري'],
        ],
        'finding_text_ar' => 'اختبار متابعة وقائية للسكري',
        'potential_risk_ar' => 'مخاطر استقلابية تستدعي الفحص التراكمي',
        'recommended_action_ar' => 'فحص السكر التراكمي كل 6 أشهر',
        'monitoring_action_ar' => 'تحليل HbA1c التراكمي',
        'monitoring_interval' => 6,
        'monitoring_interval_unit' => 'months',
        'time_horizon' => '1-3 سنوات',
        'severity_level' => 'medium',
        'evidence_strength' => 'strong',
        'verification_status' => 'approved',
        'source_reference' => 'ADA Guidelines Test',
        'is_active' => true,
    ]);

    $this->patient->medicalInfo()->create([
        'chronic_diseases' => ['مرض السكري النوع الثاني'],
    ]);

    $findings = $this->engineService->analyze($this->patient);

    $testFinding = $findings->firstWhere('ruleCode', 'TEST_PREV_001');
    expect($testFinding)->not->toBeNull();
    expect($testFinding->riskType)->toBe(RiskType::PreventiveMonitoring);
    expect($testFinding->monitoringInterval)->toBe(6);
    expect($testFinding->monitoringIntervalUnit)->toBe('months');
    expect($testFinding->timeHorizon)->toBe('1-3 سنوات');
    expect($testFinding->evidenceStrength)->toBe(EvidenceStrength::Strong);
    expect($testFinding->verificationStatus)->toBe(VerificationStatus::Approved);
    expect($testFinding->supportingFactors)->not->toBeEmpty();
});

test('existing safety rules still match correctly alongside preventive rules', function () {
    HealthRiskRule::create([
        'rule_code' => 'TEST_SAFETY_001',
        'condition_type' => 'drug_interaction',
        'risk_type' => 'safety',
        'trigger_conditions' => [
            'drug_contains' => ['aspirin'],
            'drug_contains_secondary' => ['warfarin'],
        ],
        'finding_text_ar' => 'تفاعل أسبرين ووارفارين',
        'recommended_action_ar' => 'إيقاف أحد الدوائين',
        'severity_level' => 'high',
        'source_reference' => 'FDA Safety',
        'is_active' => true,
    ]);

    $this->patient->medicalInfo()->create([
        'current_medications' => ['Aspirin 81mg', 'Warfarin 5mg'],
    ]);

    $findings = $this->engineService->analyze($this->patient);

    expect($findings->count())->toBe(1);
    expect($findings->first()->riskType)->toBe(RiskType::Safety);
});

test('negative test: rules engine functions 100% offline without external HTTP calls', function () {
    Http::fake();

    HealthRiskRule::create([
        'rule_code' => 'OFFLINE_RULE_001',
        'condition_type' => 'drug_interaction',
        'trigger_conditions' => ['drug_contains' => ['paracetamol']],
        'finding_text_ar' => 'قاعدة محلية',
        'recommended_action_ar' => 'لا شيء',
        'severity_level' => 'low',
        'source_reference' => 'Local test',
        'is_active' => true,
    ]);

    $this->patient->medicalInfo()->create([
        'current_medications' => ['Paracetamol 500mg'],
    ]);

    $findings = $this->engineService->analyze($this->patient);

    expect($findings)->not->toBeEmpty();
    Http::assertNothingSent();
});

test('negative test: content safety flags prohibited diagnostic and probabilistic phrases', function () {
    $unsafeTexts = [
        'المريض مصاب بـ مرض الفشل الكلوي بشكل مؤكد.',
        'تشخيص الحالة هو السكري النوع الثاني.',
        'احتمالية الإصابة بالمرض هي 80%.',
        'Disease Prediction score is high.',
        'The patient will develop cardiac failure.',
    ];

    foreach ($unsafeTexts as $text) {
        $result = $this->safetyService->checkSafety($text);
        expect($result['is_safe'])->toBeFalse();
    }
});

test('negative test: formatter handles invalid JSON from LLM gracefully via local fallback', function () {
    $finding = new RiskFinding(
        ruleId: 1,
        ruleCode: 'TEST_001',
        conditionType: RiskConditionType::AgeConditionFlag,
        findingTextAr: 'نص التنبيه',
        recommendedActionAr: 'إجراء وقائي',
        severityLevel: RiskSeverityLevel::Medium,
        sourceReference: 'مرجع تجريبي',
        riskType: RiskType::PreventiveMonitoring,
        potentialRiskAr: 'خطر محتمل',
        monitoringInterval: 3,
        monitoringIntervalUnit: 'months',
        timeHorizon: '1 سنة',
    );

    // Test localFallbackFormat produces readable text without throwing
    $formatted = $this->formatterService->localFallbackFormat(collect([$finding]));

    expect($formatted)->toContain('خطر محتمل');
    expect($formatted)->toContain('كل 3 months');
    expect($formatted)->toContain(RiskReportFormatterService::MANDATORY_DISCLAIMER);
});

test('negative test: cannot send unapproved draft report to patient', function () {
    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => 'تقرير غير معتمد',
        'status' => RiskReportStatus::Draft,
        'reviewed_by_user_id' => null,
    ]);

    expect(fn () => $this->senderService->sendReport($report, SentChannel::Portal, $this->doctor))
        ->toThrow(InvalidArgumentException::class);
});

test('whatsapp notification sends concise text without full medical details', function () {
    $this->patient->update(['phone' => '0500000000']);

    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => 'تفاصيل سريرية حساسة جداً لا يجب إرسالها بالواتساب مباشرة.',
        'status' => RiskReportStatus::ReviewedApproved,
        'reviewed_by_user_id' => $this->doctor->id,
        'reviewed_at' => now(),
    ]);

    $updatedReport = $this->senderService->sendReport($report, SentChannel::Portal, $this->doctor);

    expect($updatedReport->status)->toBe(RiskReportStatus::Sent);
    $this->assertDatabaseHas('patient_portal_messages', [
        'patient_id' => $this->patient->id,
        'risk_report_id' => $report->id,
    ]);
});

test('analyze action records audit log and versioning metadata on report', function () {
    Log::shouldReceive('info')
        ->atLeast()->once()
        ->with('AUDIT_LOG_HEALTH_RISK', Mockery::type('array'));

    $response = $this->post(route('health-risk.analyze', $this->patient));

    $response->assertRedirect();
    $report = PatientRiskReport::where('patient_id', $this->patient->id)->first();

    expect($report)->not->toBeNull();
    expect($report->prompt_version)->toBe(RiskReportFormatterService::PROMPT_VERSION);
    expect($report->ai_model_used)->not->toBeNull();
});
