<?php

use App\Enums\RiskReportStatus;
use App\Enums\SentChannel;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientRiskReport;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'approval_status' => 'approved',
        'is_active' => true,
    ]);

    $this->actingAs($this->doctor);

    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

test('doctor can trigger health risk analysis and create a draft report', function () {
    $response = $this->post(route('health-risk.analyze', $this->patient));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('patient_risk_reports', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => RiskReportStatus::Draft->value,
    ]);
});

test('rate limiting prevents second analysis within 24 hours without force parameter', function () {
    // First analysis
    $this->post(route('health-risk.analyze', $this->patient));

    // Second analysis immediately
    $response = $this->post(route('health-risk.analyze', $this->patient));

    $response->assertRedirect();
    $response->assertSessionHas('warning');

    expect(PatientRiskReport::where('patient_id', $this->patient->id)->count())->toBe(1);
});

test('doctor can approve draft report', function () {
    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => "نص التقرير التجريبي.\n\nهذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.",
        'status' => RiskReportStatus::Draft,
    ]);

    $response = $this->post(route('health-risk.approve', [$this->patient, $report]));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    expect($report->fresh()->status)->toBe(RiskReportStatus::ReviewedApproved);
    expect($report->fresh()->reviewed_by_user_id)->toBe($this->doctor->id);
    expect($report->fresh()->reviewed_at)->not->toBeNull();
});

test('doctor can edit draft report text', function () {
    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => "نص قديم.\n\nهذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.",
        'status' => RiskReportStatus::Draft,
    ]);

    $editedText = "نص معدل بواسطة الدكتور مع الملاحظات الجديدة.\n\nهذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.";

    $response = $this->post(route('health-risk.edit', [$this->patient, $report]), [
        'edited_message_ar' => $editedText,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    expect($report->fresh()->status)->toBe(RiskReportStatus::ReviewedEdited);
    expect($report->fresh()->edited_message_ar)->toBe($editedText);
    expect($report->fresh()->reviewed_by_user_id)->toBe($this->doctor->id);
});

test('doctor can reject draft report', function () {
    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => 'نص التقرير',
        'status' => RiskReportStatus::Draft,
    ]);

    $response = $this->post(route('health-risk.reject', [$this->patient, $report]));

    $response->assertRedirect();
    $response->assertSessionHas('info');

    expect($report->fresh()->status)->toBe(RiskReportStatus::Rejected);
});

test('cannot send unreviewed draft report', function () {
    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => 'نص التقرير المسودة',
        'status' => RiskReportStatus::Draft,
        'reviewed_by_user_id' => null,
    ]);

    $response = $this->post(route('health-risk.send', [$this->patient, $report]), [
        'sent_channel' => 'portal',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('sending approved report via portal creates portal message', function () {
    $report = PatientRiskReport::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'generated_by_user_id' => $this->doctor->id,
        'raw_findings' => [],
        'formatted_message_ar' => "نص الرسالة المعتمدة.\n\nهذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.",
        'status' => RiskReportStatus::ReviewedApproved,
        'reviewed_by_user_id' => $this->doctor->id,
        'reviewed_at' => now(),
    ]);

    $response = $this->post(route('health-risk.send', [$this->patient, $report]), [
        'sent_channel' => 'portal',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    expect($report->fresh()->status)->toBe(RiskReportStatus::Sent);
    expect($report->fresh()->sent_channel)->toBe(SentChannel::Portal);

    $this->assertDatabaseHas('patient_portal_messages', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'risk_report_id' => $report->id,
    ]);
});
