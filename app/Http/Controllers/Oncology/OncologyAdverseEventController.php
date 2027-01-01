<?php

namespace App\Http\Controllers\Oncology;

use App\Enums\Oncology\AdverseEventAction;
use App\Enums\Oncology\AdverseEventOutcome;
use App\Http\Controllers\Controller;
use App\Models\OncologyAdverseEvent;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Services\Oncology\OncologyAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OncologyAdverseEventController extends Controller
{
    public function __construct(
        protected OncologyAuditService $auditService,
    ) {}

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'event_term' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'ctcae_version' => ['nullable', 'string', 'max:16'],
            'ctcae_grade' => ['nullable', 'integer', 'between:1,5'],
            'severity_label' => ['nullable', 'string', 'max:64'],
            'onset_date' => ['required', 'date'],
            'resolution_date' => ['nullable', 'date', 'after_or_equal:onset_date'],
            'outcome' => ['required', Rule::enum(AdverseEventOutcome::class)],
            'causality' => ['nullable', 'in:unrelated,unlikely,possible,probable,definite'],
            'action_taken' => ['required', Rule::enum(AdverseEventAction::class)],
            'is_serious' => ['nullable', 'boolean'],
            'treatment_plan_id' => ['nullable', 'exists:oncology_treatment_plans,id'],
            'treatment_cycle_id' => ['nullable', 'exists:oncology_treatment_cycles,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'management_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $doctorId = current_actor_doctor_id();

        if (! empty($validated['treatment_plan_id'])) {
            abort_if(! OncologyTreatmentPlan::whereKey($validated['treatment_plan_id'])->where('doctor_id', $doctorId)->where('patient_id', $patient->id)->exists(), 403);
        }

        if (! empty($validated['treatment_cycle_id'])) {
            abort_if(! OncologyTreatmentCycle::whereKey($validated['treatment_cycle_id'])->where('doctor_id', $doctorId)->where('patient_id', $patient->id)->exists(), 403);
        }

        $grade = isset($validated['ctcae_grade']) ? (int) $validated['ctcae_grade'] : null;

        $event = OncologyAdverseEvent::create([
            'doctor_id' => $doctorId,
            'patient_id' => $patient->id,
            'branch_id' => $patient->branch_id ?? current_branch_id(),
            'treatment_plan_id' => $validated['treatment_plan_id'] ?? null,
            'treatment_cycle_id' => $validated['treatment_cycle_id'] ?? null,
            'event_term' => $validated['event_term'],
            'category' => $validated['category'] ?? null,
            'ctcae_version' => ! empty($validated['ctcae_version']) ? $validated['ctcae_version'] : '5.0',
            'ctcae_grade' => $grade,
            'severity_label' => $validated['severity_label'] ?? null,
            'onset_date' => $validated['onset_date'],
            'resolution_date' => $validated['resolution_date'] ?? null,
            'outcome' => $validated['outcome'],
            'causality' => $validated['causality'] ?? null,
            'action_taken' => $validated['action_taken'],
            'is_serious' => $request->boolean('is_serious') || ($grade !== null && $grade >= 4),
            'description' => $validated['description'] ?? null,
            'management_notes' => $validated['management_notes'] ?? null,
            'progression_history' => [[
                'date' => $validated['onset_date'],
                'grade' => $grade,
                'outcome' => $validated['outcome'],
                'note' => 'تسجيل أولي: '.($validated['description'] ?? $validated['event_term']),
                'recorded_by' => current_user()?->name,
            ]],
        ]);

        $this->auditService->log('created', $event, $patient->id, null, [
            'event_term' => $event->event_term,
            'ctcae_grade' => $event->ctcae_grade,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'adverse-events'])
            ->with('success', 'تم تسجيل الأثر الجانبي بنجاح.');
    }

    public function recordProgression(Request $request, OncologyAdverseEvent $adverseEvent): RedirectResponse
    {
        abort_unless($adverseEvent->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $adverseEvent->patient);

        $validated = $request->validate([
            'ctcae_grade' => ['nullable', 'integer', 'between:1,5'],
            'outcome' => ['required', Rule::enum(AdverseEventOutcome::class)],
            'action_taken' => ['nullable', Rule::enum(AdverseEventAction::class)],
            'resolution_date' => ['nullable', 'date', 'after_or_equal:'.$adverseEvent->onset_date->format('Y-m-d')],
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $history = $adverseEvent->progression_history ?? [];
        $history[] = [
            'date' => now()->toDateString(),
            'grade' => $validated['ctcae_grade'] ?? $adverseEvent->ctcae_grade,
            'outcome' => $validated['outcome'],
            'note' => $validated['note'],
            'recorded_by' => current_user()?->name,
        ];

        $old = $adverseEvent->only(['ctcae_grade', 'outcome', 'action_taken']);

        $adverseEvent->update([
            'ctcae_grade' => $validated['ctcae_grade'] ?? $adverseEvent->ctcae_grade,
            'outcome' => $validated['outcome'],
            'action_taken' => $validated['action_taken'] ?? $adverseEvent->action_taken,
            'resolution_date' => $validated['resolution_date'] ?? ($validated['outcome'] === AdverseEventOutcome::Resolved->value ? now()->toDateString() : $adverseEvent->resolution_date),
            'progression_history' => $history,
        ]);

        $this->auditService->log('updated', $adverseEvent, $adverseEvent->patient_id, $old, [
            'ctcae_grade' => $adverseEvent->ctcae_grade,
            'outcome' => $adverseEvent->outcome->value,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $adverseEvent->patient, 'tab' => 'adverse-events'])
            ->with('success', 'تم تحديث تطور الأثر الجانبي وإضافته للسجل التاريخي.');
    }
}
