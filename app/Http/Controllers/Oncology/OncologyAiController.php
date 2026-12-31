<?php

namespace App\Http\Controllers\Oncology;

use App\Http\Controllers\Controller;
use App\Models\OncologyAiInsight;
use App\Models\Patient;
use App\Services\Oncology\OncologyAiAssistantService;
use App\Services\Oncology\OncologyAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OncologyAiController extends Controller
{
    public function __construct(
        protected OncologyAiAssistantService $aiAssistant,
        protected OncologyAuditService $auditService,
    ) {}

    public function generate(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('view', $patient);

        $validated = $request->validate([
            'insight_type' => ['required', 'in:history_summary,lab_trends,treatment_timeline,imaging_comparison,full_review'],
            'doctor_question' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor = current_doctor();
        abort_unless($doctor !== null, 403);

        $insight = $this->aiAssistant->generateInsight(
            $patient,
            $doctor,
            $validated['insight_type'],
            $validated['doctor_question'] ?? null,
        );

        $flashKey = $insight->safety_passed ? 'success' : 'warning';
        $flashMessage = $insight->safety_passed
            ? 'تم توليد الملخص بنجاح مع توثيق المصادر — يُرجى مراجعة الطبيب المختص.'
            : 'تم تفعيل ضوابط السلامة السريرية على هذا الطلب لحماية المريض.';

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'ai'])
            ->with($flashKey, $flashMessage);
    }

    public function markReviewed(OncologyAiInsight $insight): RedirectResponse
    {
        abort_unless($insight->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $insight->patient);

        $insight->update([
            'reviewed_at' => now(),
            'reviewed_by_name' => current_user()?->name,
        ]);

        $this->auditService->log('reviewed', $insight, $insight->patient_id, null, [
            'reviewed_by' => current_user()?->name,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $insight->patient, 'tab' => 'ai'])
            ->with('success', 'تم توثيق مراجعة الطبيب لملخص المساعد الذكي.');
    }
}
