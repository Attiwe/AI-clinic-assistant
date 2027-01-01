<?php

use App\Enums\SpecialtyType;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PhysioSession;
use App\Support\CurrentBranch;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function setupDoctorWithSpecialty(SpecialtyType $specialty): array
{
    $doctor = Doctor::factory()->create(['specialty' => $specialty->value]);
    test()->actingAs($doctor);

    $branch = Branch::factory()->create([
        'doctor_id' => $doctor->id,
        'specialty' => $specialty,
        'is_active' => true,
    ]);

    app(CurrentBranch::class)->set($branch->id);

    return [$doctor, $branch];
}

it('shows the physio sessions link in sidebar when branch specialty is physiotherapy', function () {
    setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);

    $response = $this->get(route('dashboard'));

    $response->assertOk();
    $response->assertSee('id="nav-physio-sessions"', false);
    $response->assertSee('جلسات العلاج الطبيعي');
});

it('does not show the physio sessions link in sidebar when branch specialty is not physiotherapy', function () {
    setupDoctorWithSpecialty(SpecialtyType::Dental);

    $response = $this->get(route('dashboard'));

    $response->assertOk();
    $response->assertDontSee('id="nav-physio-sessions"', false);
});

it('can render the global index page of physiotherapy sessions', function () {
    [$doctor, $branch] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch->id]);

    $session = PhysioSession::create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'session_number' => 1,
        'session_date' => today(),
        'pain_scale' => 4,
    ]);

    $response = $this->get(route('physio.sessions.global-index'));

    $response->assertOk();
    $response->assertSee($patient->name);
    $response->assertSee('سجل جلسات العلاج الطبيعي العام');
});

it('can search physiotherapy sessions by patient name on the global index page', function () {
    [$doctor, $branch] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient1 = Patient::factory()->create(['name' => 'Ahmed Ali', 'doctor_id' => $doctor->id, 'branch_id' => $branch->id]);
    $patient2 = Patient::factory()->create(['name' => 'Salem Mohamed', 'doctor_id' => $doctor->id, 'branch_id' => $branch->id]);

    PhysioSession::create([
        'patient_id' => $patient1->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'session_number' => 1,
        'session_date' => today(),
    ]);

    PhysioSession::create([
        'patient_id' => $patient2->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'session_number' => 1,
        'session_date' => today(),
    ]);

    $response = $this->get(route('physio.sessions.global-index', ['search' => 'Ahmed']));

    $response->assertOk();
    $response->assertSee('Ahmed Ali');
    $response->assertDontSee('Salem Mohamed');
});

it('allows a doctor to delete a physio session and redirects back', function () {
    [$doctor, $branch] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch->id]);
    $session = PhysioSession::create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'session_number' => 1,
        'session_date' => today(),
    ]);

    $response = $this->from(route('physio.sessions.global-index'))
        ->delete(route('physio.sessions.destroy', [$patient, $session]));

    $response->assertRedirect(route('physio.sessions.global-index'));
    $this->assertDatabaseMissing('physio_sessions', ['id' => $session->id]);
});

it('allows a doctor to edit a physio session of their patient', function () {
    [$doctor, $branch] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch->id]);
    $session = PhysioSession::create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'session_number' => 1,
        'session_date' => today(),
    ]);

    $response = $this->get(route('physio.sessions.edit', [$patient, $session]));

    $response->assertOk();
    $response->assertSee('تعديل جلسة العلاج الطبيعي');
});

it('allows a doctor to update a physio session of their patient', function () {
    [$doctor, $branch] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch->id]);
    $session = PhysioSession::create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'session_number' => 1,
        'session_date' => today(),
    ]);

    $response = $this->put(route('physio.sessions.update', [$patient, $session]), [
        'session_number' => 1,
        'session_date' => today()->format('Y-m-d'),
        'pain_scale' => 5,
        'patient_progress' => 'Improved flexibility',
    ]);

    $response->assertRedirect(route('physio.sessions.show', [$patient, $session]));
    $this->assertDatabaseHas('physio_sessions', [
        'id' => $session->id,
        'pain_scale' => 5,
        'patient_progress' => 'Improved flexibility',
    ]);
});

it('prevents a doctor from editing another doctor\'s patient session', function () {
    [$doctor1, $branch1] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient = Patient::factory()->create(['doctor_id' => $doctor1->id, 'branch_id' => $branch1->id]);
    $session = PhysioSession::create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor1->id,
        'branch_id' => $branch1->id,
        'session_number' => 1,
        'session_date' => today(),
    ]);

    $doctor2 = Doctor::factory()->create();
    $this->actingAs($doctor2);

    $this->get(route('physio.sessions.edit', [$patient, $session]))->assertNotFound();
});

it('allows a doctor to store a new physio session', function () {
    [$doctor, $branch] = setupDoctorWithSpecialty(SpecialtyType::Physiotherapy);
    $patient = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch->id]);

    $response = $this->post(route('physio.sessions.store', $patient), [
        'session_number' => 1,
        'session_date' => today()->format('Y-m-d'),
        'pain_scale' => 5,
        'patient_progress' => 'Initial progress',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('physio_sessions', [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'session_number' => 1,
        'pain_scale' => 5,
        'patient_progress' => 'Initial progress',
    ]);
});

it('returns SVG markup for all specialty icons and plain labels for options', function () {
    foreach (SpecialtyType::cases() as $specialty) {
        $svg = $specialty->icon('w-4 h-4');

        expect($svg)
            ->toStartWith('<svg ')
            ->toContain('class="w-4 h-4"')
            ->toContain('viewBox="0 0 24 24"')
            ->toEndWith('</svg>');

        foreach ($specialty->sidebarTools() as $tool) {
            expect($tool['icon'])->toStartWith('<svg ')->toEndWith('</svg>');
        }

        foreach ($specialty->dashboardQuickActions() as $action) {
            expect($action['icon'])->toStartWith('<svg ')->toEndWith('</svg>');
        }
    }

    foreach (SpecialtyType::options() as $label) {
        expect($label)->not->toContain('<svg');
    }
});

it('renders unescaped specialty SVG icons on dashboard, branches, settings, and clean options on register', function () {
    setupDoctorWithSpecialty(SpecialtyType::Dental);

    $dentalSvgPath = 'M7 4C5.5 4 4 5.5 4 8';

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee($dentalSvgPath, false)
        ->assertDontSee('&lt;svg', false);

    $this->get(route('branches.index'))
        ->assertOk()
        ->assertSee($dentalSvgPath, false)
        ->assertDontSee('&lt;svg', false);

    $this->get(route('settings.edit'))
        ->assertOk()
        ->assertSee($dentalSvgPath, false)
        ->assertDontSee('&lt;svg', false);

    auth()->logout();

    $this->get(route('register'))
        ->assertOk()
        ->assertSee(SpecialtyType::Dental->label())
        ->assertSee($dentalSvgPath, false)
        ->assertDontSee('&lt;svg', false);
});

it('renders a fallback SVG icon when doctor specialty is custom text', function () {
    $doctor = Doctor::factory()->create(['specialty' => 'باطنة عامة وخبرة إكلينيكية']);
    $this->actingAs($doctor);

    $fallbackPath = 'M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16';

    $this->get(route('settings.edit'))
        ->assertOk()
        ->assertSee('باطنة عامة وخبرة إكلينيكية')
        ->assertSee($fallbackPath, false)
        ->assertDontSee('&lt;svg', false);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('باطنة عامة وخبرة إكلينيكية')
        ->assertSee($fallbackPath, false)
        ->assertDontSee('&lt;svg', false);
});
