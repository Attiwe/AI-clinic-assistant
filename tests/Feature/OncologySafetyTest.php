<?php

use App\Enums\Oncology\LabFlag;
use App\Models\Doctor;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Services\Oncology\OncologyLabEvaluationService;
use Database\Seeders\OncologyClinicalThresholdSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(OncologyClinicalThresholdSeeder::class);
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('does not call a wrong unit or unknown test normal', function () {
    $service = app(OncologyLabEvaluationService::class);

    expect($service->evaluate($this->doctor->id, 'ANC', 5)['flag'])->toBe(LabFlag::NotEvaluated);
    expect($service->evaluate($this->doctor->id, 'ANC', 900, null, null, 'cells/µL')['flag'])->toBe(LabFlag::NotEvaluated)
        ->and($service->evaluate($this->doctor->id, 'NEUT', 1)['flag'])->toBe(LabFlag::NotEvaluated)
        ->and($service->evaluate($this->doctor->id, 'ANC', 0.2, null, null, 'x10^3/uL')['flag'])->toBe(LabFlag::CriticalLow);
});

it('needs a reason to complete without labs, shows readiness, and shifts later cycles on delay', function () {
    $plan = OncologyTreatmentPlan::create([
        'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id,
        'plan_name' => 'P', 'modality' => 'chemotherapy', 'status' => 'active',
    ]);
    [$first, $second] = collect([1, 2])->map(fn ($n) => OncologyTreatmentCycle::create([
        'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id, 'treatment_plan_id' => $plan->id,
        'cycle_number' => $n, 'session_number' => 1, 'status' => 'scheduled',
        'scheduled_date' => today()->addDays($n * 21),
    ]))->all();

    $this->get(route('oncology.treatments.cycles.readiness', $first))->assertOk();
    $this->patch(route('oncology.treatments.cycles.update', $first), ['status' => 'completed'])->assertSessionHasErrors('override_reason');
    $this->patch(route('oncology.treatments.cycles.update', $first), ['status' => 'delayed', 'delay_days' => 7, 'delay_reason' => 'x'])->assertSessionHasNoErrors();

    expect($second->fresh()->scheduled_date->toDateString())->toBe(today()->addDays(49)->toDateString());
});
