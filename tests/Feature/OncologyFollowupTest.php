<?php

use App\Models\Doctor;
use App\Models\OncologyProfile;
use App\Models\OncologySymptomReport;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Services\Oncology\OncologyCumulativeDoseService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id, 'portal_token' => str_repeat('a', 40), 'portal_token_expires_at' => now()->addDay(),
    ]);
    OncologyProfile::create([
        'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id, 'cancer_type' => 'x', 'primary_site' => 'y',
        'staging_system' => 'TNM', 'disease_status' => 'active', 'prior_doxorubicin_mg_m2' => 300,
    ]);
});

it('flags fever from the portal and shows it to the doctor', function () {
    $token = $this->patient->portal_token;
    $this->get(route('patient-portal.symptoms.create', $token))->assertOk();
    $this->post(route('patient-portal.symptoms.store', $token), ['temperature' => 38.2])->assertSessionHas('urgent');

    expect(OncologySymptomReport::first()->is_urgent)->toBeTrue();
    $this->actingAs($this->doctor)->get(route('oncology.dashboard'))->assertOk()->assertSee('حرارة 38.2');
});

it('sums doxorubicin, marks unknown units, and renders the board report', function () {
    $plan = OncologyTreatmentPlan::create([
        'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id,
        'plan_name' => 'AC', 'modality' => 'chemotherapy', 'status' => 'active', 'reference_bsa_m2' => 2,
    ]);
    foreach ([['60', 'mg/m²'], ['120', 'mg'], ['5', 'ml']] as $i => [$dose, $unit]) {
        OncologyTreatmentCycle::create([
            'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id, 'treatment_plan_id' => $plan->id,
            'cycle_number' => $i + 1, 'session_number' => 1, 'status' => 'completed', 'scheduled_date' => today(),
            'administered_drugs' => [['name' => 'Doxorubicin', 'dose' => $dose, 'unit' => $unit]],
        ]);
    }

    $result = app(OncologyCumulativeDoseService::class)->doxorubicin($this->patient);

    expect($result['total'])->toBe(420.0)->and($result['uncounted'])->toBe(1);
    $this->actingAs($this->doctor)->get(route('oncology.patients.report', $this->patient))->assertOk()->assertSee('420');
});

it('links the general patient file to the oncology file for oncology clinics only', function () {
    $branch = App\Models\Branch::factory()->create(['doctor_id' => $this->doctor->id, 'specialty' => 'oncology']);
    app(App\Support\CurrentBranch::class)->set($branch->id);
    $this->patient->update(['branch_id' => $branch->id]);

    $this->actingAs($this->doctor)->get(route('patients.show', $this->patient))
        ->assertOk()->assertSee(route('oncology.patients.show', $this->patient), false);
});

it('opens the oncology file directly from quick search and does not call an alerted patient stable', function () {
    $branch = App\Models\Branch::factory()->create(['doctor_id' => $this->doctor->id, 'specialty' => 'oncology']);
    app(App\Support\CurrentBranch::class)->set($branch->id);
    $this->patient->update(['branch_id' => $branch->id, 'name' => 'Quick Search Person']);
    OncologySymptomReport::create(['doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id, 'temperature' => 39, 'is_urgent' => true]);
    $this->actingAs($this->doctor);

    $this->get(route('oncology.dashboard', ['search' => 'Quick Search', 'open' => 1]))
        ->assertRedirect(route('oncology.patients.show', $this->patient));
    $this->get(route('patients.show', $this->patient))->assertSee('تنبيهات أورام تحتاج مراجعة')->assertDontSee('الحالة مستقرة');
    $this->get(route('patients.index'))->assertSee(route('oncology.patients.show', $this->patient), false);
});

it('offers protocol data for autofill with doses left empty', function () {
    $this->seed(Database\Seeders\OncologyProtocolSeeder::class);

    $this->actingAs($this->doctor)->get(route('oncology.patients.show', $this->patient))
        ->assertOk()->assertSee('data-fill=', false)->assertSee('Doxorubicin |  |  | IV', false);
});

it('copies a global template, edits only the copy, and protects the original', function () {
    $this->seed(Database\Seeders\OncologyProtocolSeeder::class);
    $this->actingAs($this->doctor);
    $original = App\Models\OncologyProtocol::where('code', 'REF-AC-T')->first();
    $data = ['name' => 'Mine', 'modality' => 'chemotherapy', 'regimen_drugs_text' => 'Doxorubicin | IV | Day 1 |'];

    $this->post(route('oncology.protocols.copy', $original))->assertSessionHasNoErrors();
    $copy = App\Models\OncologyProtocol::where('doctor_id', $this->doctor->id)->firstOrFail();
    $this->put(route('oncology.protocols.update', $copy), $data)->assertSessionHasNoErrors();
    $this->put(route('oncology.protocols.update', $original), $data)->assertForbidden();

    expect($copy->fresh()->name)->toBe('Mine')->and($original->fresh()->name)->not->toBe('Mine');
    $this->get(route('oncology.protocols.index'))->assertOk()->assertSee('Mine');
});
