<?php

namespace App\Http\Controllers;

use App\Models\DailyCashRegister;
use App\Models\Transaction;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashRegisterController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Show cash register history.
     */
    public function index(Request $request): View
    {
        $registers = DailyCashRegister::where('branch_id', current_branch_id())
            ->orderByDesc('register_date')
            ->paginate(15);

        return view('cash-register.index', compact('registers'));
    }

    /**
     * Show today's cash register.
     */
    public function today(): View
    {
        $register = $this->accountingService->getOrCreateTodayRegister(current_actor_doctor_id());
        $register->recalculate();

        // Get today's transactions for detail view
        $transactions = Transaction::with('patient')
            ->where('branch_id', current_branch_id())
            ->whereDate('transaction_date', today())
            ->orderBy('created_at')
            ->get();

        return view('cash-register.today', compact('register', 'transactions'));
    }

    /**
     * Close today's register.
     */
    public function close(Request $request): RedirectResponse
    {
        $register = $this->accountingService->getOrCreateTodayRegister(current_actor_doctor_id());

        if ($register->is_closed) {
            return back()->with('info', 'خزينة اليوم مغلقة بالفعل.');
        }

        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($request->has('notes')) {
            $register->update(['notes' => $request->input('notes')]);
        }

        $this->accountingService->closeDailyRegister($register);

        return back()->with('success', 'تم إغلاق خزينة اليوم بنجاح.');
    }
}
