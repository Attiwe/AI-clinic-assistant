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
use App\Actions\Appointments\CreateAppointmentAction;
use App\DTOs\AppointmentDTO;
use App\Models\Patient;
use App\Services\Oncology\OncologyReadinessService;
use Illuminate\Validation\ValidationException;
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
        protected OncologyReadinessService $readiness,
    ) {}

    public function readinessScreen(OncologyTreatmentCycle $cycle)
    {
        abort_unless($cycle->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('view', $cycle->patient);

        return view('oncology.cycles.readiness', [
            'cycle' => $cycle->load('treatmentPlan', 'patient.oncologyProfile'),
            'labs' => $this->readiness->latestLabs($cycle->patient),
            'concerns' => $this->readiness->concerns($cycle->patient),
            'events' => $cycle->patient->oncologyAdverseEvents()->whereIn('outcome', ['ongoing', 'resolving'])->get(),
            'statuses' => CycleStatus::cases(),
        ]);
    }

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

        $this->ensureReadyToComplete($request, $plan->patient, $validated['status']);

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

    public function updateCycle(Request $request, OncologyTreatmentCycle $cycle, CreateAppointmentAction $createAppointment): RedirectResponse
    {
        abort_unless($cycle->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $cycle->patient);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(CycleStatus::class)],
            'actual_date' => ['nullable', 'date'],
            'delay_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'delay_reason' => ['nullable', 'string', 'max:1000'],
            'clinical_notes' => ['nullable', 'string', 'max:3000'],
            'administered_text' => ['nullable', 'string', 'max:3000'],
            'override_reason' => ['nullable', 'string', 'max:1000'],
            'appointment_time' => ['nullable', 'date_format:H:i'],
        ]);

        if ($validated['status'] === CycleStatus::Delayed->value && empty(trim((string) ($validated['delay_reason'] ?? '')))) {
            return back()->withErrors(['delay_reason' => 'يُرجى ذكر سبب التأجيل عند تحديد الحالة كمؤجلة.'])->withInput();
        }

        // Gate only the transition, so notes on a completed cycle stay editable.
        if ($cycle->status !== CycleStatus::Completed) {
            $this->ensureReadyToComplete($request, $cycle->patient, $validated['status']);
        }

        if (! empty($validated['appointment_time'])) {
            $staff = auth('staff')->user();
            abort_if($staff && ! $staff->hasPermission('appointments.create'), 403);
        }

        $shift = $validated['status'] === CycleStatus::Delayed->value && isset($validated['delay_days'])
            ? $validated['delay_days'] - (int) $cycle->delay_days
            : 0;

        $old = $cycle->only(['status', 'actual_date', 'delay_reason']);
        DB::beginTransaction();
        $cycle->update([
            'status' => $validated['status'],
            'actual_date' => $validated['actual_date'] ?? ($validated['status'] === CycleStatus::Completed->value ? now()->toDateString() : $cycle->actual_date),
            'delay_days' => $validated['delay_days'] ?? $cycle->delay_days,
            'delay_reason' => $validated['delay_reason'] ?? $cycle->delay_reason,
            'clinical_notes' => $validated['clinical_notes'] ?? $cycle->clinical_notes,
            'completed_by_name' => $validated['status'] === CycleStatus::Completed->value ? current_user()?->name : $cycle->completed_by_name,
        ]);

        if ($shift !== 0) {
            OncologyTreatmentCycle::where('treatment_plan_id', $cycle->treatment_plan_id)
                ->where('status', CycleStatus::Scheduled->value)
                ->where('scheduled_date', '>', $cycle->scheduled_date)
                ->get()
                ->each(fn ($next) => $next->update(['scheduled_date' => $next->scheduled_date->addDays($shift)]));
        }

        // administered: name | actual dose | unit | reduction % | reason
        $given = [];
        foreach (preg_split('/\R/', trim($validated['administered_text'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $line) {
            $parts = array_pad(array_map('trim', explode('|', $line)), 5, null);
            $given[] = array_combine(['name', 'dose', 'unit', 'reduction_percent', 'reason'], array_slice($parts, 0, 5));
        }
        if ($given) {
            $cycle->update(['administered_drugs' => $given]);
        }

        // Booking applies to this cycle on its planned (or delayed) date.
        if (! empty($validated['appointment_time']) && ! $cycle->appointment_id) {
            $date = $cycle->scheduled_date->copy()->addDays($cycle->status === CycleStatus::Delayed ? (int) $cycle->delay_days : 0);
            $appointment = $createAppointment->execute(new AppointmentDTO(
                doctor_id: $cycle->doctor_id,
                patient_id: $cycle->patient_id,
                appointment_date: $date->toDateString(),
                appointment_time: $validated['appointment_time'],
                type: 'follow_up',
                notes: 'دورة علاج أورام رقم '.$cycle->cycle_number,
                branch_id: $cycle->branch_id,
            ));
            $cycle->update(['appointment_id' => $appointment->id]);
        }

        DB::commit();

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
    protected function ensureReadyToComplete(Request $request, Patient $patient, string $status): void
    {
        if ($status !== CycleStatus::Completed->value) {
            return;
        }

        $concerns = $this->readiness->concerns($patient);

        if ($concerns && ! $request->filled('override_reason')) {
            throw ValidationException::withMessages([
                'override_reason' => 'لا يمكن تسجيل الدورة مكتملة بدون سبب موثق: '.implode(' ', $concerns),
            ]);
        }

        if ($concerns) {
            $this->auditService->log('readiness_override', $patient, $patient->id, null, [
                'concerns' => $concerns,
                'reason' => $request->input('override_reason'),
            ]);
        }
    }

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
