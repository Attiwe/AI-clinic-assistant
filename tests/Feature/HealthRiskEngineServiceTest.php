<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\HealthRiskRule;
use App\Models\Patient;
use App\Models\PatientMedicalInfo;
use App\Services\HealthRisk\HealthRiskEngineService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create(['approval_status' => 'approved']);
    $this->engineService = app(HealthRiskEngineService::class);
});

test('it matches drug_interaction rule when patient takes matching medication', function () {
    $rule = HealthRiskRule::create([
        'rule_code' => 'TEST_DRUG_001',
        'condition_type' => 'drug_interaction',
        'trigger_conditions' => [
            'drug_contains' => ['metformin'],
            'drug_contains_secondary' => ['contrast'],
        ],
        'finding_text_ar' => 'تفاعل الميتفورمين مع الصبغة',
        'recommended_action_ar' => 'إيقاف الدواء',
        'severity_level' => 'high',
        'source_reference' => 'PLACEHOLDER - test',
        'is_active' => true,
    ]);

    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $patient->medicalInfo()->create([
        'current_medications' => ['Metformin 500mg', 'Contrast Injection'],
    ]);

    $findings = $this->engineService->analyze($patient);

    $testFinding = $findings->firstWhere('ruleCode', 'TEST_DRUG_001');
    expect($testFinding)->not->toBeNull();
    expect($testFinding->severityLevel->value)->toBe('high');
});

test('it does not match rule when secondary drug is missing', function () {
    HealthRiskRule::create([
        'rule_code' => 'TEST_DRUG_002',
        'condition_type' => 'drug_interaction',
        'trigger_conditions' => [
            'drug_contains' => ['metformin'],
            'drug_contains_secondary' => ['contrast_missing'],
        ],
        'finding_text_ar' => 'تفاعل الميتفورمين مع الصبغة',
        'recommended_action_ar' => 'إيقاف الدواء',
        'severity_level' => 'high',
        'source_reference' => 'PLACEHOLDER - test',
        'is_active' => true,
    ]);

    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $patient->medicalInfo()->create([
        'current_medications' => ['Metformin 500mg'],
    ]);

    $findings = $this->engineService->analyze($patient);

    expect($findings->firstWhere('ruleCode', 'TEST_DRUG_002'))->toBeNull();
});

test('it matches age_condition_flag when patient age exceeds min_age', function () {
    HealthRiskRule::create([
        'rule_code' => 'TEST_AGE_001',
        'condition_type' => 'age_condition_flag',
        'trigger_conditions' => [
            'min_age' => 60,
            'condition_contains' => ['سكري_اختبار'],
        ],
        'finding_text_ar' => 'تنبيه كبار السن مع السكري',
        'recommended_action_ar' => 'متابعة دورية',
        'severity_level' => 'medium',
        'source_reference' => 'PLACEHOLDER - test',
        'is_active' => true,
    ]);

    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'age' => 65,
        'birth_date' => now()->subYears(65)->format('Y-m-d'),
    ]);
    $patient->medicalInfo()->create([
        'chronic_diseases' => ['مرض سكري_اختبار النوع الأول'],
    ]);

    $findings = $this->engineService->analyze($patient);

    $testFinding = $findings->firstWhere('ruleCode', 'TEST_AGE_001');
    expect($testFinding)->not->toBeNull();
    expect($testFinding->ruleCode)->toBe('TEST_AGE_001');
});

test('it ignores inactive rules', function () {
    HealthRiskRule::create([
        'rule_code' => 'TEST_INACTIVE_001',
        'condition_type' => 'drug_interaction',
        'trigger_conditions' => [
            'drug_contains' => ['metformin'],
        ],
        'finding_text_ar' => 'تنبيه غير نشط',
        'recommended_action_ar' => 'لا يوجد',
        'severity_level' => 'low',
        'source_reference' => 'PLACEHOLDER - test',
        'is_active' => false,
    ]);

    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    PatientMedicalInfo::create([
        'patient_id' => $patient->id,
        'current_medications' => ['Metformin 500mg'],
    ]);

    $findings = $this->engineService->analyze($patient);

    expect($findings)->isEmpty();
});

test('it recognizes medical data from prescriptions and radiologies even without medicalInfo', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $appointment = Appointment::factory()->create(['patient_id' => $patient->id, 'doctor_id' => $this->doctor->id]);

    expect($this->engineService->hasPatientMedicalData($patient))->toBeFalse();

    $patient->prescriptions()->create([
        'appointment_id' => $appointment->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Pantoprazole 40 mg',
        'dosage' => '1 tablet',
        'frequency' => 'daily',
        'prescription_date' => now(),
    ]);

    expect($this->engineService->hasPatientMedicalData($patient))->toBeTrue();
    expect($patient->all_medications)->toContain('Pantoprazole 40 mg');
});

test('it matches drug interaction rules using patient prescription records', function () {
    HealthRiskRule::create([
        'rule_code' => 'TEST_RX_001',
        'condition_type' => 'drug_interaction',
        'trigger_conditions' => [
            'drug_contains' => ['pantoprazole'],
        ],
        'finding_text_ar' => 'تنبيه دواعي استخدام البانتوبرازول',
        'recommended_action_ar' => 'مراجعة حموضة المعدة',
        'severity_level' => 'low',
        'source_reference' => 'TEST - Rx',
        'is_active' => true,
    ]);

    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $appointment = Appointment::factory()->create(['patient_id' => $patient->id, 'doctor_id' => $this->doctor->id]);

    $patient->prescriptions()->create([
        'appointment_id' => $appointment->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Pantoprazole 40 mg',
        'dosage' => 'قرص واحد',
        'frequency' => 'مرة يومياً',
        'prescription_date' => now(),
    ]);

    $findings = $this->engineService->analyze($patient);

    expect($findings->firstWhere('ruleCode', 'TEST_RX_001'))->not->toBeNull();
});
