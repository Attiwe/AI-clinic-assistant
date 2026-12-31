<?php

namespace App\Http\Controllers\Oncology;

use App\Enums\Oncology\CycleStatus;
use App\Enums\Oncology\RecistResponse;
use App\Enums\Oncology\TreatmentIntent;
use App\Enums\Oncology\TreatmentModality;
use App\Http\Controllers\Controller;
use App\Models\OncologyProtocol;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Services\Oncology\OncologyAuditService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OncologyTreatmentController extends Controller
{
    public function __construct(
        protected OncologyAuditService $auditService,
    ) {}

    public function storePlan(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'protocol_id' => ['nullable', 'exists:oncology_protocols,id'],
            'plan_name' => ['required', 'string', 'max:255'],
            'modality' => ['required', Rule::enum(TreatmentModality::class)],
            'intent' => ['nullable', Rule::enum(TreatmentIntent::class)],
            'line_of_therapy' => ['nullable', 'string', 'max:64'],
            'status' => ['required', 'in:planned,active,on_hold,completed,discontinued'],
            'start_date' => ['nullable', 'date'],
            'expected_end_date' => ['nullable', 'date'],
            'total_cycles' => ['nullable', 'integer', 'min:1', 'max:200'],
            'cycle_length_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'prescribed_drugs_text' => ['nullable', 'string', 'max:5000'],
            'reference_weight_kg' => ['nullable', 'numeric', 'min:1', 'max:400'],
            'reference_bsa_m2' => ['nullable', 'numeric', 'min:0.1', 'max:5'],
            'radiotherapy_site' => ['nullable', 'string', 'max:255'],
            'radiotherapy_total_dose_gy' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'radiotherapy_fractions' => ['nullable', 'integer', 'min:1', 'max:100'],
            'radiotherapy_daily_dose_gy' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'radiotherapy_technique' => ['nullable', 'string', 'max:100'],
            'response_status' => ['nullable', Rule::enum(RecistResponse::class)],
            'response_notes' => ['nullable', 'string', 'max:3000'],
            'clinical_notes' => ['nullable', 'string', 'max:5000'],
            'generate_cycles' => ['nullable', 'boolean'],
        ]);

        // Ensure referenced protocol is visible to this doctor (prevents cross-tenant reference)
        if (! empty($validated['protocol_id'])) {
            $protocol = OncologyProtocol::visibleToDoctor(current_actor_doctor_id())
                ->whereKey($validated['protocol_id'])
                ->first();
            abort_if(! $protocol, 403, 'البروتوكول المحدد غير مصرح باستخدامه.');
        }

        $drugs = $this->parseDrugLines($validated['prescribed_drugs_text'] ?? '');

        DB::transaction(function () use ($request, $patient, $validated, $drugs) {
            $plan = OncologyTreatmentPlan::create([
                'doctor_id' => current_actor_doctor_id(),
                'patient_id' => $patient->id,
                'branch_id' => $patient->branch_id ?? current_branch_id(),
                'oncology_profile_id' => $patient->oncologyProfile?->id,
                'protocol_id' => $validated['protocol_id'] ?? null,
                'plan_name' => $validated['plan_name'],
                'modality' => $validated['modality'],
                'intent' => $validated['intent'] ?? null,
                'line_of_therapy' => $validated['line_of_therapy'] ?? null,
                'status' => $validated['status'],
                'start_date' => $validated['start_date'] ?? null,
                'expected_end_date' => $validated['expected_end_date'] ?? null,
                'total_cycles' => $validated['total_cycles'] ?? null,
                'cycle_length_days' => $validated['cycle_length_days'] ?? null,
                'prescribed_drugs' => $drugs,
                'reference_weight_kg' => $validated['reference_weight_kg'] ?? null,
                'reference_bsa_m2' => $validated['reference_bsa_m2'] ?? null,
                'radiotherapy_site' => $validated['radiotherapy_site'] ?? null,
                'radiotherapy_total_dose_gy' => $validated['radiotherapy_total_dose_gy'] ?? null,
                'radiotherapy_fractions' => $validated['radiotherapy_fractions'] ?? null,
                'radiotherapy_daily_dose_gy' => $validated['radiotherapy_daily_dose_gy'] ?? null,
                'radiotherapy_technique' => $validated['radiotherapy_technique'] ?? null,
                'response_status' => $validated['response_status'] ?? null,
                'response_notes' => $validated['response_notes'] ?? null,
                'clinical_notes' => $validated['clinical_notes'] ?? null,
            ]);

            if ($request->boolean('generate_cycles') && $plan->total_cycles && $plan->start_date) {
                $lengthDays = $plan->cycle_length_days ?: 21;
                $start = Carbon::parse($plan->start_date);

                for ($i = 1; $i <= $plan->total_cycles; $i++) {
                    OncologyTreatmentCycle::create([
                        'doctor_id' => $plan->doctor_id,
                        'patient_id' => $patient->id,
                        'branch_id' => $plan->branch_id,
                        'treatment_plan_id' => $plan->id,
                        'cycle_number' => $i,
                        'session_number' => 1,
                        'scheduled_date' => $start->copy()->addDays(($i - 1) * $lengthDays)->toDateString(),
                        'status' => CycleStatus::Scheduled->value,
                    ]);
                }
            }

            $this->auditService->log('created', $plan, $patient->id, null, [
                'plan_name' => $plan->plan_name,
                'modality' => $plan->modality->value,
                'total_cycles' => $plan->total_cycles,
            ]);
        });

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'treatments'])
            ->with('success', 'تم إنشاء خطة العلاج بنجاح.');
    }

    public function updatePlanStatus(Request $request, OncologyTreatmentPlan $plan): RedirectResponse
    {
        abort_unless($plan->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $plan->patient);

        $validated = $request->validate([
            'status' => ['required', 'in:planned,active,on_hold,completed,discontinued'],
            'response_status' => ['nullable', Rule::enum(RecistResponse::class)],
            'response_notes' => ['nullable', 'string', 'max:3000'],
            'discontinuation_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $plan->only(['status', 'response_status']);

        $plan->update([
            'status' => $validated['status'],
            'response_status' => $validated['response_status'] ?? $plan->response_status,
            'response_notes' => $validated['response_notes'] ?? $plan->response_notes,
            'discontinuation_reason' => $validated['discontinuation_reason'] ?? $plan->discontinuation_reason,
            'actual_end_date' => in_array($validated['status'], ['completed', 'discontinued'], true)
                ? ($plan->actual_end_date ?? now()->toDateString())
                : null,
        ]);

        $this->auditService->log('status_changed', $plan, $plan->patient_id, $old, [
            'status' => $validated['status'],
            'response_status' => $validated['response_status'] ?? null,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $plan->patient, 'tab' => 'treatments'])
            ->with('success', 'تم تحديث حالة خطة العلاج والاستجابة بنجاح.');
    }

    public function storeCycle(Request $request, OncologyTreatmentPlan $plan): RedirectResponse
    {
        abort_unless($plan->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $plan->patient);

        $validated = $request->validate([
            'cycle_number' => ['required', 'integer', 'min:1', 'max:500'],
            'session_number' => ['nullable', 'integer', 'min:1', 'max:100'],
            'scheduled_date' => ['required', 'date'],
            'actual_date' => ['nullable', 'date'],
            'status' => ['required', Rule::enum(CycleStatus::class)],
            'delay_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'delay_reason' => ['nullable', 'string', 'max:1000'],
            'radiotherapy_fraction_number' => ['nullable', 'integer', 'min:1', 'max:100'],
            'radiotherapy_dose_given_gy' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'pre_treatment_assessment' => ['nullable', 'string', 'max:3000'],
            'clinical_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        if ($validated['status'] === CycleStatus::Delayed->value && empty(trim((string) ($validated['delay_reason'] ?? '')))) {
            return back()->withErrors(['delay_reason' => 'يُرجى ذكر سبب التأجيل عند تحديد الحالة كمؤجلة.'])->withInput();
        }

        $cycle = OncologyTreatmentCycle::create([
            'doctor_id' => $plan->doctor_id,
            'patient_id' => $plan->patient_id,
            'branch_id' => $plan->branch_id,
            'treatment_plan_id' => $plan->id,
            'cycle_number' => $validated['cycle_number'],
            'session_number' => $validated['session_number'] ?? 1,
            'scheduled_date' => $validated['scheduled_date'],
            'actual_date' => $validated['actual_date'] ?? null,
            'status' => $validated['status'],
            'delay_days' => $validated['delay_days'] ?? null,
            'delay_reason' => $validated['delay_reason'] ?? null,
            'radiotherapy_fraction_number' => $validated['radiotherapy_fraction_number'] ?? null,
            'radiotherapy_dose_given_gy' => $validated['radiotherapy_dose_given_gy'] ?? null,
            'pre_treatment_assessment' => $validated['pre_treatment_assessment'] ?? null,
            'clinical_notes' => $validated['clinical_notes'] ?? null,
            'completed_by_name' => $validated['status'] === CycleStatus::Completed->value ? current_user()?->name : null,
        ]);

        $this->auditService->log('created', $cycle, $plan->patient_id, null, [
            'cycle_number' => $cycle->cycle_number,
            'status' => $cycle->status->value,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $plan->patient, 'tab' => 'treatments'])
            ->with('success', 'تم إضافة الدورة/الجلسة العلاجية بنجاح.');
    }

    public function updateCycle(Request $request, OncologyTreatmentCycle $cycle): RedirectResponse
    {
        abort_unless($cycle->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $cycle->patient);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(CycleStatus::class)],
            'actual_date' => ['nullable', 'date'],
            'delay_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'delay_reason' => ['nullable', 'string', 'max:1000'],
            'clinical_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        if ($validated['status'] === CycleStatus::Delayed->value && empty(trim((string) ($validated['delay_reason'] ?? '')))) {
            return back()->withErrors(['delay_reason' => 'يُرجى ذكر سبب التأجيل عند تحديد الحالة كمؤجلة.'])->withInput();
        }

        $old = $cycle->only(['status', 'actual_date', 'delay_reason']);
        $cycle->update([
            'status' => $validated['status'],
            'actual_date' => $validated['actual_date'] ?? ($validated['status'] === CycleStatus::Completed->value ? now()->toDateString() : $cycle->actual_date),
            'delay_days' => $validated['delay_days'] ?? $cycle->delay_days,
            'delay_reason' => $validated['delay_reason'] ?? $cycle->delay_reason,
            'clinical_notes' => $validated['clinical_notes'] ?? $cycle->clinical_notes,
            'completed_by_name' => $validated['status'] === CycleStatus::Completed->value ? current_user()?->name : $cycle->completed_by_name,
        ]);

        $this->auditService->log('status_changed', $cycle, $cycle->patient_id, $old, [
            'status' => $cycle->status->value,
            'delay_reason' => $cycle->delay_reason,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $cycle->patient, 'tab' => 'treatments'])
            ->with('success', 'تم تحديث حالة الدورة العلاجية بنجاح.');
    }

    /**
     * Parse lines formatted as: Drug Name | Dose | Unit | Route | Schedule | Notes
     *
     * @return list<array<string, ?string>>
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
                'dose' => $parts[1] ?? null,
                'unit' => $parts[2] ?? null,
                'route' => $parts[3] ?? null,
                'schedule' => $parts[4] ?? null,
                'notes' => $parts[5] ?? null,
            ];
        }

        return $drugs;
    }
}
