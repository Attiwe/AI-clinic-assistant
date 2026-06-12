<?php

namespace App\Http\Controllers;

use App\Enums\BraceType;
use App\Enums\OrthodonticCaseStatus;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\OrthodonticSession;
use App\Models\Patient;
use App\Support\CurrentBranch;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrthodonticCaseController extends Controller
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    /**
     * Display the Orthodontics Dashboard.
     */
    public function dashboard(): View
    {
        $doctorId = auth()->id();
        $branchId = $this->currentBranch->id();

        // Stats — scoped to doctor and branch
        $caseBase = OrthodonticCase::where('doctor_id', $doctorId)->where('branch_id', $branchId);

        $activeCases = (clone $caseBase)->where('status', 'active')->count();

        $monthlyRevenue = OrthodonticPayment::paid()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $totalOutstanding = (clone $caseBase)->sum('total_amount') - (clone $caseBase)->sum('paid_amount');

        $overdueInstallmentsCount = OrthodonticPayment::overdue()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->count();

        // Distribution by Brace Type
        $braceStats = [
            'metal' => (clone $caseBase)->where('brace_type', BraceType::Metal)->count(),
            'ceramic' => (clone $caseBase)->where('brace_type', BraceType::Ceramic)->count(),
            'clear_aligners' => (clone $caseBase)->where('brace_type', BraceType::ClearAligners)->count(),
        ];

        // Recent cases
        $recentCases = (clone $caseBase)->with(['patient', 'branch'])
            ->latest()
            ->take(5)
            ->get();

        // Overdue payments
        $overduePayments = OrthodonticPayment::with(['case.patient'])
            ->overdue()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Upcoming periodic sessions
        $upcomingSessions = OrthodonticSession::with(['case.patient'])
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->where('next_appointment_date', '>=', now()->toDateString())
            ->orderBy('next_appointment_date')
            ->take(5)
            ->get();

        return view('orthodontics.dashboard', compact(
            'activeCases',
            'monthlyRevenue',
            'totalOutstanding',
            'overdueInstallmentsCount',
            'braceStats',
            'recentCases',
            'overduePayments',
            'upcomingSessions'
        ));
    }

    /**
     * Display a listing of orthodontic cases.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->trim()->value();
        $braceType = $request->string('brace_type')->trim()->value();

        $query = OrthodonticCase::where('doctor_id', auth()->id())
            ->with(['patient', 'branch']);

        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($braceType) {
            $query->where('brace_type', $braceType);
        }

        $cases = $query->latest()->paginate(10)->withQueryString();
        $statuses = OrthodonticCaseStatus::cases();
        $braceTypes = BraceType::cases();

        return view('orthodontics.cases.index', compact('cases', 'statuses', 'braceTypes', 'search', 'status', 'braceType'));
    }

    /**
     * Show the form for creating a new orthodontic case.
     */
    public function create(Request $request): View
    {
        $patientId = $request->integer('patient_id');
        $selectedPatient = $patientId ? Patient::find($patientId) : null;

        if ($selectedPatient) {
            $this->authorizePatient($selectedPatient);
        }

        $patients = Patient::where('doctor_id', auth()->id())->orderBy('name')->get();
        $braceTypes = BraceType::cases();
        $statuses = OrthodonticCaseStatus::cases();

        return view('orthodontics.cases.create', compact('patients', 'selectedPatient', 'braceTypes', 'statuses'));
    }

    /**
     * Store a newly created orthodontic case.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'brace_type' => 'required|string|in:'.implode(',', array_column(BraceType::cases(), 'value')),
            'status' => 'required|string|in:'.implode(',', array_column(OrthodonticCaseStatus::cases(), 'value')),
            'start_date' => 'required|date',
            'estimated_duration_months' => 'required|integer|min:1|max:120',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);
        $this->authorizePatient($patient);

        $paidAmount = (float) ($validated['paid_amount'] ?? 0);
        if ($paidAmount > $validated['total_amount']) {
            return back()->withErrors(['paid_amount' => 'المبلغ المدفوع لا يمكن أن يتجاوز إجمالي تكلفة العلاج.'])->withInput();
        }

        $case = DB::transaction(function () use ($validated, $paidAmount) {
            $case = OrthodonticCase::create(array_merge($validated, [
                'doctor_id' => auth()->id(),
                'branch_id' => $this->currentBranch->id(),
                'paid_amount' => $paidAmount,
            ]));

            // Register down payment if paid_amount > 0
            if ($paidAmount > 0) {
                OrthodonticPayment::create([
                    'orthodontic_case_id' => $case->id,
                    'doctor_id' => auth()->id(),
                    'branch_id' => $this->currentBranch->id(),
                    'amount' => $paidAmount,
                    'payment_date' => $validated['start_date'],
                    'due_date' => $validated['start_date'],
                    'payment_method' => 'cash',
                    'status' => 'paid',
                    'notes' => 'دفعة مقدمة عند فتح الحالة',
                ]);
            }

            return $case;
        });

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم إنشاء حالة تقويم الأسنان للمريض بنجاح.');
    }

    /**
     * Display the orthodontic case details.
     */
    public function show(OrthodonticCase $case): View
    {
        $case->load(['patient', 'sessions.appointment', 'payments', 'photos']);

        $sessions = $case->sessions()->orderBy('session_number')->get();
        $payments = $case->payments()->orderBy('due_date')->orderBy('created_at')->get();
        $photos = $case->photos()->latest('taken_at')->get();

        return view('orthodontics.cases.show', compact('case', 'sessions', 'payments', 'photos'));
    }

    /**
     * Show the form for editing the orthodontic case.
     */
    public function edit(OrthodonticCase $case): View
    {
        $braceTypes = BraceType::cases();
        $statuses = OrthodonticCaseStatus::cases();

        return view('orthodontics.cases.edit', compact('case', 'braceTypes', 'statuses'));
    }

    /**
     * Update the orthodontic case.
     */
    public function update(Request $request, OrthodonticCase $case): RedirectResponse
    {
        $validated = $request->validate([
            'brace_type' => 'required|string|in:'.implode(',', array_column(BraceType::cases(), 'value')),
            'status' => 'required|string|in:'.implode(',', array_column(OrthodonticCaseStatus::cases(), 'value')),
            'start_date' => 'required|date',
            'estimated_duration_months' => 'required|integer|min:1|max:120',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
        ]);

        $case->update($validated);

        // Recalculate paid amount based on actual payments
        $this->recalculatePaidAmount($case);

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم تحديث بيانات حالة التقويم بنجاح.');
    }

    /**
     * Remove the orthodontic case.
     */
    public function destroy(OrthodonticCase $case): RedirectResponse
    {
        $case->delete();

        return redirect()
            ->route('ortho.cases.index')
            ->with('success', 'تم حذف ملف حالة التقويم بنجاح.');
    }

    /**
     * Generate installment schedule.
     */
    public function generateInstallments(Request $request, OrthodonticCase $case): RedirectResponse
    {
        $validated = $request->validate([
            'installment_amount' => 'required|numeric|min:1',
            'start_date' => 'required|date',
        ]);

        $installmentAmount = (float) $validated['installment_amount'];
        $remaining = $case->remaining_amount;

        if ($remaining <= 0) {
            return back()->with('error', 'لا يوجد رصيد متبقي لتقسيطه.');
        }

        $startDate = Carbon::parse($validated['start_date']);

        DB::transaction(function () use ($case, $installmentAmount, $remaining, $startDate) {
            // Delete existing pending payments to regenerate schedule
            $case->payments()->pending()->delete();

            $balance = $remaining;
            $count = 1;

            while ($balance > 0) {
                $amountToSchedule = min($installmentAmount, $balance);

                OrthodonticPayment::create([
                    'orthodontic_case_id' => $case->id,
                    'doctor_id' => auth()->id(),
                    'branch_id' => $case->branch_id,
                    'amount' => $amountToSchedule,
                    'payment_date' => null,
                    'due_date' => $startDate->copy()->addMonths($count - 1)->format('Y-m-d'),
                    'payment_method' => 'cash',
                    'status' => 'pending',
                    'notes' => "قسط شهري رقم {$count}",
                ]);

                $balance -= $amountToSchedule;
                $count++;
            }
        });

        return back()->with('success', 'تم توليد جدول الأقساط الشهرية بنجاح.');
    }

    /**
     * Recalculate paid amount from registered paid payments.
     */
    protected function recalculatePaidAmount(OrthodonticCase $case): void
    {
        $paidSum = $case->payments()->paid()->sum('amount');
        $case->update(['paid_amount' => $paidSum]);
    }

    /**
     * Ensure the patient belongs to the authenticated doctor.
     */
    protected function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->doctor_id === auth()->id(), 403);
    }
}
