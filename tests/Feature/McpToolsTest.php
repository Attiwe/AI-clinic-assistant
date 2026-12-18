<?php

use App\Mcp\McpContext;
use App\Mcp\ToolRegistry;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'working_hours' => [
            'monday' => ['is_open' => true, 'open' => '10:00', 'close' => '18:00'],
            'tuesday' => ['is_open' => true, 'open' => '10:00', 'close' => '18:00'],
            'wednesday' => ['is_open' => true, 'open' => '10:00', 'close' => '18:00'],
            'thursday' => ['is_open' => true, 'open' => '10:00', 'close' => '18:00'],
            'friday' => ['is_open' => false, 'open' => '10:00', 'close' => '18:00'],
            'saturday' => ['is_open' => true, 'open' => '10:00', 'close' => '18:00'],
            'sunday' => ['is_open' => true, 'open' => '10:00', 'close' => '18:00'],
        ],
    ]);

    $this->branch1 = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'الفرع الرئيسي',
    ]);
    $this->branch2 = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'فرع العبور',
    ]);

    $this->patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch1->id,
        'name' => 'سارة محمد',
        'phone' => '01123456789',
        'age' => 28,
        'gender' => 'female',
    ]);

    $this->context = McpContext::forDoctor($this->doctor, $this->branch1->id);
    app()->instance(McpContext::class, $this->context);
    $this->registry = app(ToolRegistry::class);
});

it('lists all branches for doctor with list_my_branches', function () {
    $result = $this->registry->execute('list_my_branches', $this->context, []);

    expect($result)->toBeArray()
        ->and($result['total_branches'])->toBe(2)
        ->and($result['current_branch_id'])->toBe($this->branch1->id)
        ->and($result['branches'][0]['is_current'])->toBeTrue()
        ->and($result['branches'][1]['is_current'])->toBeFalse();
});

it('fetches patient details with get_patient_details', function () {
    $result = $this->registry->execute('get_patient_details', $this->context, [
        'patient_id' => $this->patient->id,
    ]);

    expect($result)->toBeArray()
        ->and($result['patient_id'])->toBe($this->patient->id)
        ->and($result['name'])->toBe('سارة محمد')
        ->and($result['medical_profile'])->toBeArray();
});

it('generates clinical summary without RAG via get_patient_ai_summary', function () {
    $result = $this->registry->execute('get_patient_ai_summary', $this->context, [
        'patient_id' => $this->patient->id,
    ]);

    expect($result)->toBeArray()
        ->and($result['patient_id'])->toBe($this->patient->id)
        ->and($result['clinical_summary'])->toBeString()
        ->and($result['clinical_summary'])->toContain('سارة محمد');
});

it('retrieves available slots via get_available_slots', function () {
    // Pick next Monday
    $monday = now()->next(1)->toDateString();

    $result = $this->registry->execute('get_available_slots', $this->context, [
        'date' => $monday,
    ]);

    expect($result)->toBeArray()
        ->and($result['date'])->toBe($monday)
        ->and($result['is_closed'])->toBeFalse()
        ->and($result['total_available'])->toBeGreaterThan(0);
});

it('calculates financial summary accurately via get_financial_summary', function () {
    $today = today()->toDateString();

    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch1->id,
        'patient_id' => $this->patient->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 500,
        'payment_method' => 'cash',
        'transaction_date' => $today,
    ]);

    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch1->id,
        'patient_id' => null,
        'type' => 'expense',
        'category' => 'supplies',
        'amount' => 150,
        'payment_method' => 'cash',
        'transaction_date' => $today,
    ]);

    $result = $this->registry->execute('get_financial_summary', $this->context, [
        'start_date' => $today,
        'end_date' => $today,
    ]);

    expect($result)->toBeArray()
        ->and($result['total_income'])->toEqual(500.0)
        ->and($result['total_expenses'])->toEqual(150.0)
        ->and($result['net_profit'])->toEqual(350.0);
});

it('validates input schemas and rejects invalid arguments gracefully', function () {
    // Missing patient_id
    expect(fn () => $this->registry->execute('get_patient_details', $this->context, []))
        ->toThrow(InvalidArgumentException::class);

    // Empty search query
    expect(fn () => $this->registry->execute('search_patients', $this->context, ['query' => '']))
        ->toThrow(InvalidArgumentException::class);

    // Non-existent patient ID
    expect(fn () => $this->registry->execute('get_patient_details', $this->context, ['patient_id' => 999999]))
        ->toThrow(InvalidArgumentException::class);

    // Invalid date range (start > end)
    expect(fn () => $this->registry->execute('get_financial_summary', $this->context, [
        'start_date' => '2026-12-31',
        'end_date' => '2026-01-01',
    ]))->toThrow(InvalidArgumentException::class);
});
