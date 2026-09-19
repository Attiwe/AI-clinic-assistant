<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\AccountingService;
use App\Services\CsvExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountingController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected CsvExportService $csvExportService
    ) {}

    /**
     * Accounting dashboard — financial overview.
     */
    public function dashboard(Request $request): View
    {
        Gate::authorize('viewAny', Transaction::class);

        $doctorId = current_actor_doctor_id();
        $period = $request->input('period', 'month');

        // Determine date range
        [$from, $to] = AccountingService::getDateRangeForPeriod($period);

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
            ->where('branch_id', current_branch_id())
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
            ->where('branch_id', current_branch_id())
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
        $totalsQuery = Transaction::where('branch_id', current_branch_id())
            ->whereBetween('transaction_date', [$from, $to]);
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
            'doctor_id' => current_actor_doctor_id(),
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
    public function exportTransactions(Request $request): StreamedResponse
    {
        Gate::authorize('viewAny', Transaction::class);

        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());

        $transactions = Transaction::with('patient')
            ->where('branch_id', current_branch_id())
            ->whereBetween('transaction_date', [$from, $to])
            ->orderByDesc('transaction_date')
            ->get();

        $filename = 'transactions_'.$from.'_to_'.$to.'.csv';
        $headers = ['التاريخ', 'النوع', 'الفئة', 'المريض', 'المبلغ', 'طريقة الدفع', 'الوصف'];

        return $this->csvExportService->export(
            $transactions,
            $headers,
            fn (Transaction $t) => [
                $t->transaction_date->format('Y-m-d'),
                $t->type_label,
                $t->category_label,
                $t->patient?->name ?? '—',
                number_format((float) $t->amount, 2),
                $t->payment_method_label,
                $t->description ?? '—',
            ],
            $filename
        );
    }

    /**
     * PDF report for a given period.
     */
    public function reportPdf(Request $request): View
    {
        Gate::authorize('viewAny', Transaction::class);

        $doctorId = current_actor_doctor_id();
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());

        $doctor = current_doctor();
        $pnl = $this->accountingService->getProfitAndLoss($doctorId, $from, $to);
        $summary = $this->accountingService->getFinancialSummary($doctorId, $from, $to);

        $transactions = Transaction::with('patient')
            ->where('branch_id', current_branch_id())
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
