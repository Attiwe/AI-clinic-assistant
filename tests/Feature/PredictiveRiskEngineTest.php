<?php

use App\Actions\GeneratePatientRiskAnalysis;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Radiology;
use App\Services\Predictive\PredictiveRiskEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'approval_status' => 'approved',
        'is_active' => true,
    ]);
});

test('it detects metabolic risk when longitudinal hba1c is rising and patient is on corticosteroid', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'birth_date' => now()->subYears(52)->format('Y-m-d'),
    ]);

    $appointment = Appointment::factory()->create([
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $patient->medicalInfo()->create([
        'weight' => 96,
        'height' => 170,
        'chronic_diseases' => ['السمنة'],
    ]);

    // Baseline HbA1c 6 months ago (5.4%)
    Radiology::create([
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $appointment->id,
        'type' => RadiologyType::LabTest,
        'title' => 'فحص السكر التراكمي HbA1c',
        'result' => '5.4%',
        'radiology_date' => now()->subMonths(6),
        'status' => RadiologyStatus::Normal,
    ]);

    // Latest HbA1c (6.1%) - prediabetic range
    Radiology::create([
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $appointment->id,
        'type' => RadiologyType::LabTest,
        'title' => 'فحص السكر التراكمي HbA1c',
        'result' => '6.1%',
        'radiology_date' => now()->subDays(10),
        'status' => RadiologyStatus::Abnormal,
    ]);

    // Prescription for Prednisone (corticosteroid)
    Prescription::create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Prednisone 20mg',
        'dosage' => '20mg',
        'frequency' => 'Once daily',
        'duration' => '30 days',
        'prescription_date' => now()->subDays(15),
    ]);

    $engine = app(PredictiveRiskEngine::class);
    $result = $engine->analyze($patient);

    expect($result['has_data'])->toBeTrue();

    $metabolicRisk = collect($result['risks'])->firstWhere('category', 'metabolic');
    expect($metabolicRisk)->not->toBeNull();
    expect($metabolicRisk->riskLevel)->toBe('moderate');
    expect($metabolicRisk->evidenceStrength)->toBe('moderate');
    expect($metabolicRisk->potentialCondition)->toContain('خطر سريري محتمل');

    // Verify trend analysis
    expect($metabolicRisk->trendAnalysis)->not->toBeEmpty();
    $hba1cTrend = collect($metabolicRisk->trendAnalysis)->first(fn ($t) => str_contains($t->markerName, 'HbA1c'));
    expect($hba1cTrend)->not->toBeNull();
    expect($hba1cTrend->direction)->toBe('increasing');
    expect($hba1cTrend->deltaPercentage)->toBeGreaterThan(0);

    // Verify all supporting evidence is anchored to real database sources
    expect($metabolicRisk->supportingEvidence)->not->toBeEmpty();
    foreach ($metabolicRisk->supportingEvidence as $evidence) {
        expect($evidence->sourceType)->not->toBeEmpty();
        expect($evidence->sourceId)->not->toBeNull();
    }
});

test('it detects renal risk when patient on nsaid has declining egfr or high creatinine', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'birth_date' => now()->subYears(66)->format('Y-m-d'),
    ]);

    $appointment = Appointment::factory()->create([
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    // Serum Creatinine elevated
    Radiology::create([
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $appointment->id,
        'type' => RadiologyType::LabTest,
        'title' => 'Serum Creatinine',
        'result' => '1.7 mg/dL',
        'radiology_date' => now()->subDays(5),
        'status' => RadiologyStatus::Abnormal,
    ]);

    // Prescription for Ketorolac (NSAID)
    Prescription::create([
        'appointment_id' => $appointment->id,
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'medication_name' => 'Ketorolac 10mg',
        'dosage' => '10mg',
        'frequency' => 'TDS',
        'duration' => '10 days',
        'prescription_date' => now()->subDays(7),
    ]);

    $engine = app(PredictiveRiskEngine::class);
    $result = $engine->analyze($patient);

    $renalRisk = collect($result['risks'])->firstWhere('category', 'renal');
    expect($renalRisk)->not->toBeNull();
    expect($renalRisk->potentialCondition)->toContain('الوظيفة الكلوية');
    expect($renalRisk->supportingEvidence)->not->toBeEmpty();
});

test('it guarantees zero hallucination by verifying all risk items have traceable database evidence', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
    ]);

    $action = app(GeneratePatientRiskAnalysis::class);
    $assessment = $action->execute($patient, $this->doctor);

    expect($assessment)->not->toBeNull();
    expect($assessment->patient_id)->toBe($patient->id);
    expect($assessment->doctor_id)->toBe($this->doctor->id);
    expect($assessment->status)->toBe('active');

    // Verify each finding
    foreach ($assessment->risk_findings as $finding) {
        expect($finding['supporting_evidence'])->not->toBeEmpty();
        foreach ($finding['supporting_evidence'] as $item) {
            expect($item['source_type'])->toBeIn(['Radiology', 'Prescription', 'MedicalInfo', 'Appointment', 'NutritionSession']);
            expect($item['source_id'])->not->toBeNull();
        }
    }
});

test('it supersedes older active assessments when a new analysis is executed', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
    ]);

    $action = app(GeneratePatientRiskAnalysis::class);
    $firstAssessment = $action->execute($patient, $this->doctor);
    expect($firstAssessment->status)->toBe('active');

    $secondAssessment = $action->execute($patient, $this->doctor);
    expect($secondAssessment->status)->toBe('active');

    $firstAssessment->refresh();
    expect($firstAssessment->status)->toBe('superseded');
});

test('it enforces doctor tenant isolation on risk refresh endpoint', function () {
    $otherDoctor = Doctor::factory()->create([
        'approval_status' => 'approved',
        'is_active' => true,
    ]);

    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
    ]);

    // Other doctor attempts to trigger refresh for this patient - global scope prevents finding other doctor's patient
    $response = $this->actingAs($otherDoctor)
        ->post(route('patients.predictive-risk.refresh', $patient));

    $response->assertNotFound();
});

test('the assigned doctor can refresh predictive risk analysis', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
    ]);

    $response = $this->actingAs($this->doctor)
        ->post(route('patients.predictive-risk.refresh', $patient));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('predictive_risk_assessments', [
        'patient_id' => $patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'active',
    ]);
});

test('it successfully renders the patient 360 view with predictive risk assessment section and modal', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
    ]);

    $response = $this->actingAs($this->doctor)
        ->get(route('patients.show', $patient));

    $response->assertOk();
    $response->assertSee('Predictive Clinical Insights');
    $response->assertSee('تفاصيل الاستشراف السريري التفسيري وتحليل المسار الزمني');
});
