<?php

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\DailyCashRegister;
use App\Models\Doctor;
use App\Models\Expense;
use App\Models\Patient;
use App\Models\Transaction;
use App\Services\AccountingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'subscription_plan' => 'pro',
    ]);

    $this->branch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_default' => true,
    ]);

    $this->patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
    ]);

    $this->actingAs($this->doctor);
    session(['current_branch_id' => $this->branch->id]);

    $this->service = app(AccountingService::class);
});

// ──────────────────────────────────────────
// Appointment Payment Recording
// ──────────────────────────────────────────

it('records an appointment payment as an income transaction', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'patient_id' => $this->patient->id,
        'fee' => 500,
        'payment_status' => 'unpaid',
    ]);

    $transaction = $this->service->recordAppointmentPayment($appointment, 500.00, 'cash');

    expect($transaction)->toBeInstanceOf(Transaction::class)
        ->and($transaction->type)->toBe('income')
        ->and($transaction->category)->toBe('appointment_fee')
        ->and((float) $transaction->amount)->toBe(500.00)
        ->and($transaction->payment_method)->toBe('cash')
        ->and($transaction->reference_type)->toBe(Appointment::class)
        ->and($transaction->reference_id)->toBe($appointment->id);

    $appointment->refresh();
    expect($appointment->payment_status)->toBe('paid')
        ->and((float) $appointment->paid_amount)->toBe(500.00);
});

it('records a partial appointment payment correctly', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'patient_id' => $this->patient->id,
        'fee' => 500,
        'payment_status' => 'unpaid',
    ]);

    $this->service->recordAppointmentPayment($appointment, 200.00, 'cash');

    $appointment->refresh();
    expect($appointment->payment_status)->toBe('partial')
        ->and((float) $appointment->paid_amount)->toBe(200.00);
});

// ──────────────────────────────────────────
// Expense Recording
// ──────────────────────────────────────────

it('records an expense with a corresponding transaction', function () {
    $transaction = $this->service->recordExpense([
        'doctor_id' => $this->doctor->id,
        'category' => 'rent',
        'amount' => 5000,
        'description' => 'إيجار شهر يونيو',
        'expense_date' => now()->toDateString(),
        'payment_method' => 'bank_transfer',
    ]);

    expect($transaction)->toBeInstanceOf(Transaction::class)
        ->and($transaction->type)->toBe('expense')
        ->and($transaction->category)->toBe('rent')
        ->and((float) $transaction->amount)->toBe(5000.00);

    expect(Expense::count())->toBe(1);
});

// ──────────────────────────────────────────
// Transaction Reversal
// ──────────────────────────────────────────

it('reverses a transaction correctly', function () {
    $original = Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'patient_id' => $this->patient->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 300,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    $refund = $this->service->reverseTransaction($original);

    expect($refund->type)->toBe('refund')
        ->and((float) $refund->amount)->toBe(300.00)
        ->and($refund->category)->toBe('appointment_fee');
});

// ──────────────────────────────────────────
// Financial Summary
// ──────────────────────────────────────────

it('calculates the financial summary correctly', function () {
    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 1000,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => 'expense',
        'category' => 'rent',
        'amount' => 400,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    $summary = $this->service->getFinancialSummary(
        $this->doctor->id,
        now()->startOfMonth()->toDateString(),
        now()->endOfMonth()->toDateString()
    );

    expect($summary['total_income'])->toBe(1000.0)
        ->and($summary['total_expenses'])->toBe(400.0)
        ->and($summary['net_profit'])->toBe(600.0);
});

// ──────────────────────────────────────────
// Daily Cash Register
// ──────────────────────────────────────────

it('creates and recalculates a daily cash register', function () {
    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 800,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    $register = $this->service->getOrCreateTodayRegister($this->doctor->id);
    $register->recalculate();

    expect($register)->toBeInstanceOf(DailyCashRegister::class)
        ->and((float) $register->total_income)->toBe(800.0)
        ->and((float) $register->cash_in_hand)->toBe(800.0)
        ->and($register->is_closed)->toBeFalse();
});

it('closes a daily cash register', function () {
    $register = $this->service->getOrCreateTodayRegister($this->doctor->id);
    $this->service->closeDailyRegister($register);

    $register->refresh();
    expect($register->is_closed)->toBeTrue()
        ->and($register->closed_at)->not->toBeNull();
});

// ──────────────────────────────────────────
// Accounting Routes
// ──────────────────────────────────────────

it('can access the accounting dashboard', function () {
    $this->get(route('accounting.dashboard'))
        ->assertOk()
        ->assertViewIs('accounting.dashboard');
});

it('can access the transactions page', function () {
    $this->get(route('accounting.transactions'))
        ->assertOk()
        ->assertViewIs('accounting.transactions');
});

it('can record a manual payment', function () {
    $this->post(route('accounting.record-payment'), [
        'category' => 'other_income',
        'amount' => 150,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ])->assertRedirect(route('accounting.transactions'));

    expect(Transaction::count())->toBe(1);
});

it('can export transactions as CSV', function () {
    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 500,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    $this->get(route('accounting.transactions.export', [
        'from' => now()->startOfMonth()->toDateString(),
        'to' => now()->endOfMonth()->toDateString(),
    ]))->assertOk()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
});

// ──────────────────────────────────────────
// Expense CRUD Routes
// ──────────────────────────────────────────

it('can list expenses', function () {
    $this->get(route('expenses.index'))
        ->assertOk()
        ->assertViewIs('expenses.index');
});

it('can create an expense', function () {
    $this->post(route('expenses.store'), [
        'category' => 'rent',
        'amount' => 3000,
        'expense_date' => now()->toDateString(),
        'payment_method' => 'cash',
    ])->assertRedirect(route('expenses.index'));

    expect(Expense::count())->toBe(1);
    expect(Transaction::where('type', 'expense')->count())->toBe(1);
});

it('can delete an expense and its transaction', function () {
    $this->service->recordExpense([
        'doctor_id' => $this->doctor->id,
        'category' => 'supplies',
        'amount' => 200,
        'expense_date' => now()->toDateString(),
        'payment_method' => 'cash',
    ]);

    $expense = Expense::first();
    $this->delete(route('expenses.destroy', $expense))
        ->assertRedirect(route('expenses.index'));

    expect(Expense::count())->toBe(0);
    expect(Transaction::where('type', 'expense')->count())->toBe(0);
});

// ──────────────────────────────────────────
// Cash Register Routes
// ──────────────────────────────────────────

it('can view today register', function () {
    $this->get(route('cash-register.today'))
        ->assertOk()
        ->assertViewIs('cash-register.today');
});

it('can close today register', function () {
    $this->post(route('cash-register.close'))
        ->assertRedirect();

    expect(DailyCashRegister::first()->is_closed)->toBeTrue();
});

it('can update appointment payment status via route', function () {
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'patient_id' => $this->patient->id,
        'fee' => 0,
        'payment_status' => 'unpaid',
    ]);

    $this->post(route('appointments.payment', $appointment), [
        'fee' => 450,
        'paid_amount' => 450,
        'payment_method' => 'card',
    ])->assertRedirect();

    $appointment->refresh();
    expect($appointment->payment_status)->toBe('paid')
        ->and((float) $appointment->fee)->toBe(450.00)
        ->and((float) $appointment->paid_amount)->toBe(450.00)
        ->and($appointment->payment_method)->toBe('card');

    expect(Transaction::where('type', 'income')->count())->toBe(1);
});

it('scopes transactions and financial summaries to the active branch', function () {
    // Create another branch
    $otherBranch = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_default' => false,
    ]);

    // Create transaction in active branch
    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 100,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    // Create transaction in other branch
    Transaction::create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $otherBranch->id,
        'type' => 'income',
        'category' => 'appointment_fee',
        'amount' => 500,
        'payment_method' => 'cash',
        'transaction_date' => now()->toDateString(),
    ]);

    // Ensure session is set to the main active branch
    session(['current_branch_id' => $this->branch->id]);

    // Visit dashboard and verify financial calculations only include the active branch's transactions
    $response = $this->get(route('accounting.dashboard'));
    $response->assertOk();

    $summary = $response->viewData('summary');
    expect((float) $summary['total_income'])->toBe(100.0); // 100 from active branch, NOT 600

    // Visit transactions list and verify transactions from other branch are not shown
    $response = $this->get(route('accounting.transactions'));
    $response->assertOk();

    $transactions = $response->viewData('transactions');
    expect($transactions->count())->toBe(1)
        ->and((float) $transactions->first()->amount)->toBe(100.0);
});
