<?php

use App\Mcp\McpContext;
use App\Mcp\ToolRegistry;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Doctor A with two branches
    $this->doctorA = Doctor::factory()->create(['name' => 'Dr. Ahmed']);
    $this->branchA1 = Branch::factory()->create(['doctor_id' => $this->doctorA->id, 'name' => 'فرع طنطا']);
    $this->branchA2 = Branch::factory()->create(['doctor_id' => $this->doctorA->id, 'name' => 'فرع القاهرة']);

    // Doctor B with one branch
    $this->doctorB = Doctor::factory()->create(['name' => 'Dr. Mahmoud']);
    $this->branchB = Branch::factory()->create(['doctor_id' => $this->doctorB->id, 'name' => 'فرع الإسكندرية']);

    // Patients
    $this->patientA = Patient::factory()->create([
        'doctor_id' => $this->doctorA->id,
        'branch_id' => $this->branchA1->id,
        'name' => 'مريض دكتور أحمد',
        'phone' => '01011111111',
    ]);

    $this->patientB = Patient::factory()->create([
        'doctor_id' => $this->doctorB->id,
        'branch_id' => $this->branchB->id,
        'name' => 'مريض دكتور محمود',
        'phone' => '01022222222',
    ]);

    // Setup Doctor A context at Branch A1
    $this->contextA = McpContext::forDoctor($this->doctorA, $this->branchA1->id);
    app()->instance(McpContext::class, $this->contextA);
    $this->registry = app(ToolRegistry::class);
});

it('prevents doctor A from accessing doctor B patient details', function () {
    expect(fn () => $this->registry->execute(
        'get_patient_details',
        $this->contextA,
        ['patient_id' => $this->patientB->id]
    ))->toThrow(InvalidArgumentException::class);
});

it('prevents doctor A from finding doctor B patients in search', function () {
    $result = $this->registry->execute('search_patients', $this->contextA, [
        'query' => 'محمود',
    ]);

    expect($result['count'])->toBe(0)
        ->and($result['patients'])->toBeEmpty();
});

it('allows doctor A to find own patient in search', function () {
    $result = $this->registry->execute('search_patients', $this->contextA, [
        'query' => 'أحمد',
    ]);

    expect($result['count'])->toBe(1)
        ->and($result['patients'][0]['id'])->toBe($this->patientA->id);
});

it('prevents doctor A from switching to doctor B branch', function () {
    expect(fn () => $this->registry->execute(
        'switch_branch',
        $this->contextA,
        ['branch_id' => $this->branchB->id]
    ))->toThrow(InvalidArgumentException::class);
});

it('allows doctor A to switch to own authorized branch A2', function () {
    $result = $this->registry->execute('switch_branch', $this->contextA, [
        'branch_id' => $this->branchA2->id,
    ]);

    expect($result['success'])->toBeTrue()
        ->and($result['current_branch_id'])->toBe($this->branchA2->id)
        ->and($this->contextA->branchId())->toBe($this->branchA2->id);
});

it('strictly isolates daily schedule by both doctor and current branch', function () {
    $today = today()->toDateString();

    // Appointment for Doctor A at Branch A1
    $aptA1 = Appointment::factory()->create([
        'doctor_id' => $this->doctorA->id,
        'branch_id' => $this->branchA1->id,
        'patient_id' => $this->patientA->id,
        'appointment_date' => $today,
        'appointment_time' => '10:00:00',
        'status' => 'scheduled',
    ]);

    // Appointment for Doctor A at Branch A2
    $aptA2 = Appointment::factory()->create([
        'doctor_id' => $this->doctorA->id,
        'branch_id' => $this->branchA2->id,
        'patient_id' => $this->patientA->id,
        'appointment_date' => $today,
        'appointment_time' => '12:00:00',
        'status' => 'scheduled',
    ]);

    // Appointment for Doctor B at Branch B
    $aptB = Appointment::factory()->create([
        'doctor_id' => $this->doctorB->id,
        'branch_id' => $this->branchB->id,
        'patient_id' => $this->patientB->id,
        'appointment_date' => $today,
        'appointment_time' => '14:00:00',
        'status' => 'scheduled',
    ]);

    // When Doctor A is active on Branch A1:
    $result = $this->registry->execute('get_daily_schedule', $this->contextA, [
        'date' => $today,
    ]);

    expect($result['total_appointments'])->toBe(1)
        ->and($result['appointments'][0]['appointment_id'])->toBe($aptA1->id);

    // Switch Doctor A to Branch A2:
    $this->contextA->switchBranch($this->branchA2->id);

    $resultA2 = $this->registry->execute('get_daily_schedule', $this->contextA, [
        'date' => $today,
    ]);

    expect($resultA2['total_appointments'])->toBe(1)
        ->and($resultA2['appointments'][0]['appointment_id'])->toBe($aptA2->id);
});
