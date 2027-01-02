<?php

namespace App\Http\Controllers\Oncology;

use App\Enums\Oncology\LabPanelCategory;
use App\Enums\Oncology\TreatmentModality;
use App\Http\Controllers\Controller;
use App\Models\OncologyImagingAssessment;
use App\Models\OncologySymptomReport;
use App\Services\Oncology\OncologyCumulativeDoseService;
use App\Services\Oncology\OncologyReadinessService;
use Illuminate\Support\Facades\Gate;
use App\Models\OncologyClinicalThreshold;
use App\Models\OncologyProtocol;
use App\Models\Patient;
use App\Services\Oncology\OncologyAuditService;
use App\Services\Oncology\OncologyDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OncologyDashboardController extends Controller
{
    public function __construct(
        protected OncologyDashboardService $dashboardService,
        protected OncologyAuditService $auditService,
    ) {}

    public function dashboard(Request $request): View|RedirectResponse
    {
        $doctorId = current_actor_doctor_id();
        $branchId = current_branch_id();

        $data = $this->dashboardService->getDashboardData($doctorId, $branchId);

        $symptomReports = OncologySymptomReport::with('patient')->where('doctor_id', $doctorId)
            ->whereNull('reviewed_at')->orderByDesc('is_urgent')->latest()->take(50)->get();
        $data['symptomReports'] = $symptomReports;

        $search = trim((string) $request->query('search', ''));
        $patients = Patient::where('doctor_id', $doctorId)
            ->when($search !== '', fn ($q) => $q->where(fn ($sq) => $sq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")))
            ->with('oncologyProfile')
            ->latest('updated_at')
            ->take(20)
            ->get();

        // Quick search: a single match goes straight to the oncology file.
        if ($request->boolean('open') && $search !== '' && $patients->count() === 1) {
            return redirect()->route('oncology.patients.show', $patients->first());
        }

        return view('oncology.dashboard', array_merge($data, [
            'patients' => $patients,
            'search' => $search,
        ]));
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
    public function reviewSymptoms(OncologySymptomReport $report): RedirectResponse
    {
        abort_unless($report->doctor_id === current_actor_doctor_id(), 403);
        $report->update(['reviewed_at' => now(), 'reviewed_by_name' => current_user()?->name]);

        return back()->with('success', 'تم توثيق مراجعة بلاغ الأعراض.');
    }

    public function report(Patient $patient): View
    {
        abort_unless($patient->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('view', $patient);

        return view('oncology.patients.report', [
            'patient' => $patient,
            'profile' => $patient->oncologyProfile,
            'pathology' => $patient->oncologyPathologyReports()->get(),
            'imaging' => OncologyImagingAssessment::where('patient_id', $patient->id)->where('doctor_id', $patient->doctor_id)->latest('assessed_at')->get(),
            'plans' => $patient->oncologyTreatmentPlans()->with('cycles')->get(),
            'labs' => app(OncologyReadinessService::class)->latestLabs($patient),
            'events' => $patient->oncologyAdverseEvents()->get(),
            'dose' => app(OncologyCumulativeDoseService::class)->doxorubicin($patient),
        ]);
    }

}
