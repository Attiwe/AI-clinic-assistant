<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Display list of expenses.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Expense::class);

        $period = $request->input('period', 'month');
        $category = $request->input('category');
        $branchId = current_branch_id();

        $query = Expense::where('branch_id', $branchId)->orderByDesc('expense_date');

        match ($period) {
            'today' => $query->whereDate('expense_date', today()),
            'week' => $query->whereBetween('expense_date', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year),
            'year' => $query->whereYear('expense_date', now()->year),
            default => null,
        };

        if ($category) {
            $query->where('category', $category);
        }

        $expenses = $query->paginate(15)->withQueryString();

        // Period stats
        $statsQuery = Expense::where('branch_id', $branchId);
        match ($period) {
            'today' => $statsQuery->whereDate('expense_date', today()),
            'week' => $statsQuery->whereBetween('expense_date', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $statsQuery->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year),
            'year' => $statsQuery->whereYear('expense_date', now()->year),
            default => null,
        };

        $stats = [
            'total' => (float) $statsQuery->sum('amount'),
            'count' => $statsQuery->count(),
            'recurring_count' => Expense::where('branch_id', $branchId)->where('recurring', true)->count(),
        ];

        return view('expenses.index', compact('expenses', 'stats', 'period', 'category'));
    }

    /**
     * Show the create expense form.
     */
    public function create(): View
    {
        Gate::authorize('create', Expense::class);

        return view('expenses.create');
    }

    /**
     * Store a new expense.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Expense::class);

        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'expense_date' => 'required|date',
            'recurring' => 'nullable|boolean',
            'recurring_period' => 'nullable|string|in:weekly,monthly,yearly',
            'payment_method' => 'required|string|max:50',
            'receipt' => 'nullable|image|max:5120',
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }

        $this->accountingService->recordExpense([
            'doctor_id' => current_actor_doctor_id(),
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'expense_date' => $validated['expense_date'],
            'recurring' => $validated['recurring'] ?? false,
            'recurring_period' => $validated['recurring_period'] ?? null,
            'receipt_path' => $receiptPath,
            'payment_method' => $validated['payment_method'],
        ]);

        return redirect()->route('expenses.index')
            ->with('success', 'تم تسجيل المصروف بنجاح.');
    }

    /**
     * Show the edit expense form.
     */
    public function edit(Expense $expense): View
    {
        Gate::authorize('update', $expense);

        return view('expenses.edit', compact('expense'));
    }

    /**
     * Update an existing expense.
     */
    public function update(Request $request, Expense $expense): RedirectResponse
    {
        Gate::authorize('update', $expense);

        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'expense_date' => 'required|date',
            'recurring' => 'nullable|boolean',
            'recurring_period' => 'nullable|string|in:weekly,monthly,yearly',
            'receipt' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path) {
                Storage::disk('public')->delete($expense->receipt_path);
            }
            $validated['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        }

        $validated['recurring'] = $validated['recurring'] ?? false;

        $expense->update($validated);

        // Update corresponding transaction
        if ($expense->transaction) {
            $expense->transaction->update([
                'amount' => $validated['amount'],
                'category' => $validated['category'],
                'description' => $validated['description'] ?? Expense::CATEGORIES[$validated['category']] ?? $validated['category'],
                'transaction_date' => $validated['expense_date'],
            ]);
        }

        return redirect()->route('expenses.index')
            ->with('success', 'تم تعديل المصروف بنجاح.');
    }

    /**
     * Delete an expense.
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        Gate::authorize('delete', $expense);

        // Delete the corresponding transaction
        if ($expense->transaction) {
            $expense->transaction->delete();
        }

        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }

        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'تم حذف المصروف بنجاح.');
    }
}
