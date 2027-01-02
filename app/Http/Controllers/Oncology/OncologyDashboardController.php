<?php

namespace App\Http\Controllers\Oncology;

use App\Enums\Oncology\CycleStatus;
use App\Enums\Oncology\LabPanelCategory;
use App\Enums\Oncology\TreatmentModality;
use App\Http\Controllers\Controller;
use App\Models\OncologyClinicalThreshold;
use App\Models\OncologyImagingAssessment;
use App\Models\OncologyProtocol;
use App\Models\OncologySymptomReport;
use App\Models\Patient;
use App\Services\Oncology\OncologyAuditService;
use App\Services\Oncology\OncologyCumulativeDoseService;
use App\Services\Oncology\OncologyDashboardService;
use App\Services\Oncology\OncologyReadinessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OncologyDashboardController extends Controller
{
    public function __construct(
        protected OncologyDashboardService $dashboardService,
        protected OncologyAuditService $auditService,
    ) {}

    public function dashboard(Request $request): View|RedirectResponse|JsonResponse
    {
        $doctorId = current_actor_doctor_id();
        $branchId = current_branch_id();

        $data = $this->dashboardService->getDashboardData($doctorId, $branchId);

        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $allowedStatuses = ['all', 'needs_attention', 'with_profile', 'no_profile', 'active', 'remission', 'progression', 'recurrence', 'surveillance', 'palliative'];
        if (! in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = 'all';
        }

        $basePatientQuery = Patient::withoutGlobalScope('branch')
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $searchQuery = (clone $basePatientQuery)
            ->when($search !== '', fn ($q) => $q->where(fn ($sq) => $sq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")));

        // Quick search: a single match goes straight to the oncology file.
        if ($request->boolean('open') && $search !== '') {
            $matches = (clone $searchQuery)->limit(2)->get(['id']);
            if ($matches->count() === 1) {
                return redirect()->route('oncology.patients.show', $matches->first());
            }
        }

        $needsAttentionScope = function ($q) use ($doctorId) {
            $q->whereHas('oncologyLabResults', fn ($lq) => $lq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('requires_doctor_review', true)->whereNull('reviewed_at'))
                ->orWhereHas('oncologyTreatmentCycles', fn ($cq) => $cq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('status', CycleStatus::Delayed->value))
                ->orWhereHas('oncologyAdverseEvents', fn ($aq) => $aq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('ctcae_grade', '>=', 3)->whereIn('outcome', ['ongoing', 'resolving']))
                ->orWhereIn('id', OncologySymptomReport::where('doctor_id', $doctorId)->whereNull('reviewed_at')->pluck('patient_id'));
        };

        $patients = (clone $searchQuery)
            ->with([
                'oncologyProfile' => fn ($q) => $q->withoutGlobalScope('branch')->where('doctor_id', $doctorId),
                'oncologyTreatmentPlans' => fn ($q) => $q->withoutGlobalScope('branch')
                    ->where('doctor_id', $doctorId)
                    ->whereIn('status', ['active', 'planned', 'on_hold'])
                    ->with(['cycles' => fn ($cq) => $cq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->orderBy('scheduled_date')]),
                'oncologyLabResults' => fn ($q) => $q->withoutGlobalScope('branch')
                    ->where('doctor_id', $doctorId)
                    ->where('requires_doctor_review', true)
                    ->whereNull('reviewed_at')
                    ->orderByRaw("CASE WHEN flag IN ('critical_low','critical_high') THEN 0 WHEN flag IN ('warning_low','warning_high','not_evaluated') THEN 1 ELSE 2 END")
                    ->latest('test_date'),
                'oncologyAdverseEvents' => fn ($q) => $q->withoutGlobalScope('branch')
                    ->where('doctor_id', $doctorId)
                    ->whereIn('outcome', ['ongoing', 'resolving'])
                    ->orderByDesc('ctcae_grade')
                    ->latest('onset_date'),
                'oncologyImagingAssessments' => fn ($q) => $q->withoutGlobalScope('branch')
                    ->where('doctor_id', $doctorId)
                    ->latest('assessed_at'),
            ])
            ->when($statusFilter === 'needs_attention', $needsAttentionScope)
            ->when($statusFilter === 'with_profile', fn ($q) => $q->whereHas('oncologyProfile', fn ($pq) => $pq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)))
            ->when($statusFilter === 'no_profile', fn ($q) => $q->whereDoesntHave('oncologyProfile', fn ($pq) => $pq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)))
            ->when(in_array($statusFilter, ['active', 'remission', 'progression', 'recurrence', 'surveillance', 'palliative'], true), function ($q) use ($doctorId, $statusFilter) {
                $q->whereHas('oncologyProfile', fn ($pq) => $pq->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('disease_status', $statusFilter));
            })
            ->withCount([
                'oncologyLabResults as pending_labs_count' => fn ($q) => $q->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('requires_doctor_review', true)->whereNull('reviewed_at'),
                'oncologyTreatmentCycles as delayed_cycles_count' => fn ($q) => $q->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('status', CycleStatus::Delayed->value),
                'oncologyAdverseEvents as severe_aes_count' => fn ($q) => $q->withoutGlobalScope('branch')->where('doctor_id', $doctorId)->where('ctcae_grade', '>=', 3)->whereIn('outcome', ['ongoing', 'resolving']),
            ])
            ->orderByRaw(
                "CASE
                    WHEN EXISTS (SELECT 1 FROM oncology_symptom_reports WHERE oncology_symptom_reports.patient_id = patients.id AND oncology_symptom_reports.doctor_id = ? AND oncology_symptom_reports.reviewed_at IS NULL AND oncology_symptom_reports.is_urgent = 1) THEN 0
                    WHEN EXISTS (SELECT 1 FROM oncology_lab_results WHERE oncology_lab_results.patient_id = patients.id AND oncology_lab_results.doctor_id = ? AND oncology_lab_results.requires_doctor_review = 1 AND oncology_lab_results.reviewed_at IS NULL)
                      OR EXISTS (SELECT 1 FROM oncology_treatment_cycles WHERE oncology_treatment_cycles.patient_id = patients.id AND oncology_treatment_cycles.doctor_id = ? AND oncology_treatment_cycles.status = 'delayed')
                      OR EXISTS (SELECT 1 FROM oncology_adverse_events WHERE oncology_adverse_events.patient_id = patients.id AND oncology_adverse_events.doctor_id = ? AND oncology_adverse_events.ctcae_grade >= 3 AND oncology_adverse_events.outcome IN ('ongoing','resolving') AND oncology_adverse_events.deleted_at IS NULL)
                      OR EXISTS (SELECT 1 FROM oncology_symptom_reports WHERE oncology_symptom_reports.patient_id = patients.id AND oncology_symptom_reports.doctor_id = ? AND oncology_symptom_reports.reviewed_at IS NULL) THEN 1
                    WHEN EXISTS (SELECT 1 FROM oncology_profiles WHERE oncology_profiles.patient_id = patients.id AND oncology_profiles.doctor_id = ? AND oncology_profiles.deleted_at IS NULL) THEN 2
                    ELSE 3
                END ASC",
                [$doctorId, $doctorId, $doctorId, $doctorId, $doctorId, $doctorId]
            )
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $symptomsByPatient = $data['symptomReports']->groupBy('patient_id');

        $totalBranchPatients = (clone $basePatientQuery)->count();
        $patientsWithProfileCount = (clone $basePatientQuery)
            ->whereHas('oncologyProfile', fn ($pq) => $pq->withoutGlobalScope('branch')->where('doctor_id', $doctorId))
            ->count();
        $needsAttentionCount = (clone $basePatientQuery)
            ->where($needsAttentionScope)
            ->count();

        $directoryCounts = [
            'all' => $totalBranchPatients,
            'needs_attention' => $needsAttentionCount,
            'with_profile' => $patientsWithProfileCount,
            'no_profile' => max(0, $totalBranchPatients - $patientsWithProfileCount),
            'active' => (int) ($data['diseaseStatusCounts']['active'] ?? 0),
            'progression' => (int) ($data['diseaseStatusCounts']['progression'] ?? 0),
            'remission' => (int) ($data['diseaseStatusCounts']['remission'] ?? 0),
            'surveillance' => (int) ($data['diseaseStatusCounts']['surveillance'] ?? 0),
        ];

        $viewData = array_merge($data, [
            'patients' => $patients,
            'symptomsByPatient' => $symptomsByPatient,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'directoryCounts' => $directoryCounts,
        ]);

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'kpis_html' => view('oncology.partials._dashboard_kpis', $viewData)->render(),
                'filters_html' => view('oncology.partials._dashboard_filters', $viewData)->render(),
                'table_html' => view('oncology.partials._dashboard_table', $viewData)->render(),
                'search' => $search,
                'status' => $statusFilter,
            ]);
        }

        return view('oncology.dashboard', $viewData);
    }

    // ── Configurable Protocols Library ──

    public function protocolsIndex(): View
    {
        $doctorId = current_actor_doctor_id();
        $protocols = OncologyProtocol::visibleToDoctor($doctorId)
            ->orderByRaw('CASE WHEN doctor_id IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('name')
            ->get();

        return view('oncology.protocols.index', [
            'protocols' => $protocols,
            'modalities' => TreatmentModality::cases(),
        ]);
    }

    public function storeProtocol(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:64'],
            'name' => ['required', 'string', 'max:255'],
            'cancer_type' => ['nullable', 'string', 'max:255'],
            'modality' => ['required', Rule::enum(TreatmentModality::class)],
            'cycle_length_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'default_total_cycles' => ['nullable', 'integer', 'min:1', 'max:200'],
            'reference_source' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'regimen_drugs_text' => ['nullable', 'string', 'max:5000'],
        ]);

        $drugs = $this->parseDrugLines($validated['regimen_drugs_text'] ?? '');

        $protocol = OncologyProtocol::create([
            'doctor_id' => current_actor_doctor_id(),
            'code' => $validated['code'] ?? null,
            'name' => $validated['name'],
            'cancer_type' => $validated['cancer_type'] ?? null,
            'modality' => $validated['modality'],
            'cycle_length_days' => $validated['cycle_length_days'] ?? null,
            'default_total_cycles' => $validated['default_total_cycles'] ?? null,
            'regimen_drugs' => $drugs,
            'reference_source' => $validated['reference_source'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_active' => true,
        ]);

        $this->auditService->log('created', $protocol, null, null, ['name' => $protocol->name]);

        return back()->with('success', 'تم إضافة البروتوكول العلاجي للعيادة بنجاح.');
    }

    public function updateProtocol(Request $request, OncologyProtocol $protocol): RedirectResponse
    {
        abort_unless($protocol->doctor_id === current_actor_doctor_id(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cancer_type' => ['nullable', 'string', 'max:255'],
            'modality' => ['required', Rule::enum(TreatmentModality::class)],
            'cycle_length_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'default_total_cycles' => ['nullable', 'integer', 'min:1', 'max:200'],
            'reference_source' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'regimen_drugs_text' => ['nullable', 'string', 'max:5000'],
        ]);
        $validated['regimen_drugs'] = $this->parseDrugLines($validated['regimen_drugs_text'] ?? '');
        unset($validated['regimen_drugs_text']);

        $old = $protocol->only(array_keys($validated));
        $protocol->update($validated);
        $this->auditService->log('updated', $protocol, null, $old, $validated);

        return back()->with('success', 'تم تعديل البروتوكول. الخطط السابقة لم تتغير.');
    }

    public function copyProtocol(OncologyProtocol $protocol): RedirectResponse
    {
        $doctorId = current_actor_doctor_id();
        abort_unless(OncologyProtocol::visibleToDoctor($doctorId)->whereKey($protocol->id)->exists(), 403);

        $copy = $protocol->replicate();
        $copy->fill(['doctor_id' => $doctorId, 'code' => null, 'name' => mb_substr($protocol->name, 0, 240).' (نسخة)'])->save();
        $this->auditService->log('created', $copy, null, null, ['copied_from' => $protocol->id]);

        return back()->with('success', 'تم نسخ القالب. عدّل النسخة من زر "تعديل".');
    }

    public function destroyProtocol(OncologyProtocol $protocol): RedirectResponse
    {
        abort_unless($protocol->doctor_id === current_actor_doctor_id(), 403);

        $this->auditService->log('deleted', $protocol, null, ['name' => $protocol->name]);
        $protocol->delete();

        return back()->with('success', 'تم حذف البروتوكول المخصص بنجاح.');
    }

    // ── Configurable Clinical Lab Thresholds ──

    public function thresholdsIndex(): View
    {
        $doctorId = current_actor_doctor_id();
        $thresholds = OncologyClinicalThreshold::visibleToDoctor($doctorId)
            ->orderBy('panel_category')
            ->orderBy('test_code')
            ->orderByRaw('CASE WHEN doctor_id IS NULL THEN 1 ELSE 0 END ASC')
            ->get();

        return view('oncology.thresholds.index', [
            'thresholds' => $thresholds,
            'panels' => LabPanelCategory::cases(),
        ]);
    }

    public function storeThreshold(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'panel_category' => ['required', Rule::enum(LabPanelCategory::class)],
            'test_code' => ['required', 'string', 'max:64'],
            'test_name_ar' => ['required', 'string', 'max:255'],
            'test_name_en' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:32'],
            'normal_min' => ['nullable', 'numeric'],
            'normal_max' => ['nullable', 'numeric'],
            'warning_min' => ['nullable', 'numeric'],
            'warning_max' => ['nullable', 'numeric'],
            'critical_min' => ['nullable', 'numeric'],
            'critical_max' => ['nullable', 'numeric'],
            'reference_source' => ['required', 'string', 'max:255'],
            'alert_message_low_ar' => ['nullable', 'string', 'max:1000'],
            'alert_message_high_ar' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctorId = current_actor_doctor_id();
        $code = strtoupper(trim($validated['test_code']));

        $threshold = OncologyClinicalThreshold::updateOrCreate(
            ['doctor_id' => $doctorId, 'test_code' => $code],
            array_merge($validated, [
                'doctor_id' => $doctorId,
                'test_code' => $code,
                'is_active' => true,
            ])
        );

        $this->auditService->log('updated', $threshold, null, null, [
            'test_code' => $code,
            'reference_source' => $validated['reference_source'],
        ]);

        return back()->with('success', 'تم حفظ إعدادات عتبة التنبيه المخبرية بنجاح.');
    }

    public function destroyThreshold(OncologyClinicalThreshold $threshold): RedirectResponse
    {
        abort_unless($threshold->doctor_id === current_actor_doctor_id(), 403);

        $this->auditService->log('deleted', $threshold, null, ['test_code' => $threshold->test_code]);
        $threshold->delete();

        return back()->with('success', 'تم حذف التخصيص والعودة للمرجع الافتراضي.');
    }

    /**
     * Parse lines of format: Drug Name | Route | Schedule | Notes
     *
     * @return list<array{name: string, route: ?string, schedule_days: ?string, notes: ?string}>
     */
    protected function parseDrugLines(string $text): array
    {
        $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []));
        $drugs = [];

        foreach ($lines as $line) {
            $parts = array_map('trim', explode('|', $line));
            if ($parts[0] === '') {
                continue;
            }
            $drugs[] = [
                'name' => $parts[0],
                'route' => $parts[1] ?? null,
                'schedule_days' => $parts[2] ?? null,
                'notes' => $parts[3] ?? null,
            ];
        }

        return $drugs;
    }

    public function reviewSymptoms(Request $request, OncologySymptomReport $report): RedirectResponse|JsonResponse
    {
        abort_unless($report->doctor_id === current_actor_doctor_id(), 403);
        $report->update(['reviewed_at' => now(), 'reviewed_by_name' => current_user()?->name]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'تم توثيق مراجعة بلاغ الأعراض.']);
        }

        return back()->with('success', 'تم توثيق مراجعة بلاغ الأعراض.');
    }

    public function report(Patient $patient): View
    {
        abort_unless($patient->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('view', $patient);

        return view('oncology.patients.report', [
            'patient' => $patient,
            'doctor' => current_doctor(),
            'branch' => current_branch(),
            'profile' => $patient->oncologyProfile,
            'pathology' => $patient->oncologyPathologyReports()->reorder('report_date', 'desc')->get(),
            'imaging' => OncologyImagingAssessment::with('radiology')
                ->where('patient_id', $patient->id)
                ->where('doctor_id', $patient->doctor_id)
                ->latest('assessed_at')
                ->get(),
            'plans' => $patient->oncologyTreatmentPlans()->with('cycles')->get(),
            'labs' => app(OncologyReadinessService::class)->latestLabs($patient),
            'events' => $patient->oncologyAdverseEvents()->reorder('onset_date', 'desc')->get(),
            'dose' => app(OncologyCumulativeDoseService::class)->doxorubicin($patient),
        ]);
    }
}
