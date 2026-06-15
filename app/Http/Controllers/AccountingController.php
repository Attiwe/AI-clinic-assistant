<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Accounting dashboard — financial overview.
     */
    public function dashboard(Request $request): View
    {
        Gate::authorize('viewAny', Transaction::class);

        $doctorId = auth()->id();
        $period = $request->input('period', 'month');

        // Determine date range
        [$from, $to] = match ($period) {
            'today' => [today()->toDateString(), today()->toDateString()],
            'week' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'month' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'year' => [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()],
            default => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
        };

        $summary = $this->accountingService->getFinancialSummary($doctorId, $from, $to);
        $pnl = $this->accountingService->getProfitAndLoss($doctorId, $from, $to);
        $dailyTrend = $this->accountingService->getDailyTrend($doctorId, 7);

        // Today's quick stats
        $todaySummary = $this->accountingService->getFinancialSummary(
            $doctorId,
            today()->toDateString(),
            today()->toDateString()
        );

        // Cash register
        $todayRegister = $this->accountingService->getOrCreateTodayRegister($doctorId);
        $todayRegister->recalculate();

        // Recent transactions
        $recentTransactions = Transaction::with('patient')
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('accounting.dashboard', compact(
            'summary',
            'pnl',
            'dailyTrend',
            'todaySummary',
            'todayRegister',
            'recentTransactions',
            'period',
            'from',
            'to'
        ));
    }

    /**
     * Full transactions list with filters.
     */
    public function transactions(Request $request): View
    {
        Gate::authorize('viewAny', Transaction::class);

        $type = $request->input('type');
        $category = $request->input('category');
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());
        $search = $request->input('search');

        $query = Transaction::with('patient')
            ->whereBetween('transaction_date', [$from, $to])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at');

        if ($type) {
            $query->where('type', $type);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        // Calculate totals for filtered results
        $totalsQuery = Transaction::whereBetween('transaction_date', [$from, $to]);
        if ($type) {
            $totalsQuery->where('type', $type);
        }
        if ($category) {
            $totalsQuery->where('category', $category);
        }

        $totals = [
            'income' => (float) (clone $totalsQuery)->where('type', 'income')->sum('amount'),
            'expense' => (float) (clone $totalsQuery)->where('type', 'expense')->sum('amount'),
            'refund' => (float) (clone $totalsQuery)->where('type', 'refund')->sum('amount'),
        ];

        return view('accounting.transactions', compact(
            'transactions',
            'type',
            'category',
            'from',
            'to',
            'search',
            'totals'
        ));
    }

    /**
     * Record a manual payment (e.g. consultation fee outside appointment flow).
     */
    public function recordPayment(Request $request)
    {
        Gate::authorize('create', Transaction::class);

        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:50',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
        ]);

        Transaction::create([
            'doctor_id' => auth()->id(),
            'branch_id' => current_branch_id(),
            'patient_id' => $validated['patient_id'] ?? null,
            'type' => 'income',
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'description' => $validated['description'] ?? null,
            'transaction_date' => $validated['transaction_date'],
        ]);

        return redirect()->route('accounting.transactions')
            ->with('success', 'تم تسجيل الدفعة بنجاح.');
    }

    /**
     * Export transactions as CSV.
     */
    public function exportTransactions(Request $request)
    {
        Gate::authorize('viewAny', Transaction::class);

        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());

        $transactions = Transaction::with('patient')
            ->whereBetween('transaction_date', [$from, $to])
            ->orderByDesc('transaction_date')
            ->get();

        $filename = 'transactions_'.$from.'_to_'.$to.'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Arabic

            fputcsv($file, ['التاريخ', 'النوع', 'الفئة', 'المريض', 'المبلغ', 'طريقة الدفع', 'الوصف']);

            foreach ($transactions as $t) {
                fputcsv($file, [
                    $t->transaction_date->format('Y-m-d'),
                    $t->type_label,
                    $t->category_label,
                    $t->patient?->name ?? '—',
                    number_format((float) $t->amount, 2),
                    $t->payment_method_label,
                    $t->description ?? '—',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * PDF report for a given period.
     */
    public function reportPdf(Request $request): View
    {
        Gate::authorize('viewAny', Transaction::class);

        $doctorId = auth()->id();
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());

        $doctor = auth()->user();
        $pnl = $this->accountingService->getProfitAndLoss($doctorId, $from, $to);
        $summary = $this->accountingService->getFinancialSummary($doctorId, $from, $to);

        $transactions = Transaction::with('patient')
            ->whereBetween('transaction_date', [$from, $to])
            ->orderBy('transaction_date')
            ->orderBy('created_at')
            ->get();

        return view('accounting.report-pdf', compact(
            'doctor',
            'pnl',
            'summary',
            'transactions',
            'from',
            'to'
        ));
    }
}
