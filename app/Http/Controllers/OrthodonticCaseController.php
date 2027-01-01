<?php

namespace App\Http\Controllers;

use App\Enums\BraceType;
use App\Enums\OrthodonticCaseStatus;
use App\Http\Requests\GenerateInstallmentsRequest;
use App\Http\Requests\StoreOrthodonticCaseRequest;
use App\Http\Requests\UpdateOrthodonticCaseRequest;
use App\Models\OrthodonticCase;
use App\Models\Patient;
use App\Services\OrthodonticService;
use App\Support\CurrentBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrthodonticCaseController extends Controller
{
    public function __construct(
        protected CurrentBranch $currentBranch,
        protected OrthodonticService $orthodonticService
    ) {}

    /**
     * Display the Orthodontics Dashboard.
     */
    public function dashboard(): View
    {
        $stats = $this->orthodonticService->getDashboardStats(
            current_actor_doctor_id(),
            $this->currentBranch->id()
        );

        return view('orthodontics.dashboard', $stats);
    }

    /**
     * Display a listing of orthodontic cases.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->trim()->value();
        $braceType = $request->string('brace_type')->trim()->value();

        $query = OrthodonticCase::where('doctor_id', current_actor_doctor_id())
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

        $patients = Patient::where('doctor_id', current_actor_doctor_id())->orderBy('name')->get();
        $braceTypes = BraceType::cases();
        $statuses = OrthodonticCaseStatus::cases();

        return view('orthodontics.cases.create', compact('patients', 'selectedPatient', 'braceTypes', 'statuses'));
    }

    /**
     * Store a newly created orthodontic case.
     */
    public function store(StoreOrthodonticCaseRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $patient = Patient::findOrFail($validated['patient_id']);
        $this->authorizePatient($patient);

        $paidAmount = (float) ($validated['paid_amount'] ?? 0);
        if ($paidAmount > $validated['total_amount']) {
            return back()->withErrors(['paid_amount' => 'المبلغ المدفوع لا يمكن أن يتجاوز إجمالي تكلفة العلاج.'])->withInput();
        }

        $case = DB::transaction(function () use ($validated, $paidAmount) {
            $case = OrthodonticCase::create(array_merge($validated, [
                'doctor_id' => current_actor_doctor_id(),
                'branch_id' => $this->currentBranch->id(),
                'paid_amount' => 0,
            ]));

            // Down payment goes through the same path so it reaches accounting.
            if ($paidAmount > 0) {
                $this->orthodonticService->recordPayment($case, [
                    'doctor_id' => current_actor_doctor_id(),
                    'amount' => $paidAmount,
                    'payment_date' => $validated['start_date'],
                    'due_date' => $validated['start_date'],
                    'payment_method' => 'cash',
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
    public function update(UpdateOrthodonticCaseRequest $request, OrthodonticCase $case): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($case, $validated) {
            $case->update($validated);
            $this->orthodonticService->recalculatePaidAmount($case);
            $this->orthodonticService->rebalancePendingInstallments($case);
        });

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم تحديث بيانات حالة التقويم بنجاح.');
    }

    /**
     * Remove the orthodontic case.
     */
    public function destroy(OrthodonticCase $case): RedirectResponse
    {
        // Collected money stays in the books; only unpaid installments are cancelled.
        DB::transaction(function () use ($case) {
            $case->payments()->pending()->delete();
            $case->delete();
        });

        return redirect()
            ->route('ortho.cases.index')
            ->with('success', 'تم حذف ملف حالة التقويم بنجاح.');
    }

    /**
     * Generate installment schedule.
     */
    public function generateInstallments(GenerateInstallmentsRequest $request, OrthodonticCase $case): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $this->orthodonticService->generateInstallments(
                $case,
                (float) $validated['installment_amount'],
                $validated['start_date'],
                current_actor_doctor_id()
            );
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'تم توليد جدول الأقساط الشهرية بنجاح.');
    }

    /**
     * Ensure the patient belongs to the authenticated doctor.
     */
    protected function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->doctor_id === current_actor_doctor_id(), 403);
    }
}
