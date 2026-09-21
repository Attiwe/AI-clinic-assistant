<?php

use App\Models\Patient;
use Illuminate\Contracts\Console\Kernel;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$patient = Patient::find(601);
if (! $patient) {
    echo "Patient 601 not found!\n";
    exit;
}

echo 'Patient 601: '.$patient->name."\n";
$assessment = $patient->predictiveRiskAssessments()->latest()->first();
if (! $assessment) {
    echo "No assessment found for 601!\n";
    exit;
}

echo 'Assessment ID: '.$assessment->id.' Status: '.$assessment->status."\n";
echo 'Risk Findings count: '.count($assessment->risk_findings ?? [])."\n";
echo 'Biomarker Trends count: '.count($assessment->biomarker_trends ?? [])."\n";
echo json_encode($assessment->risk_findings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n";
