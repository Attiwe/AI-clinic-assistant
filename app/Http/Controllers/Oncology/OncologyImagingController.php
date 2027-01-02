<?php

namespace App\Http\Controllers\Oncology;

use App\DTOs\RadiologyDTO;
use App\Enums\Oncology\RecistResponse;
use App\Enums\Oncology\ResponseAssessmentSystem;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Http\Controllers\Controller;
use App\Models\OncologyImagingAssessment;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use App\Services\Oncology\OncologyAuditService;
use App\Services\RadiologyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OncologyImagingController extends Controller
{
    public function __construct(
        protected RadiologyService $radiologyService,
        protected OncologyAuditService $auditService,
    ) {}

    /**
     * Create or assess an imaging study reusing the existing Radiology model and private file storage.
     */
    public function storeWithAssessment(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'type' => ['required', Rule::enum(RadiologyType::class)],
            'title' => ['nullable', 'string', 'max:255', 'required_without:files'],
            'body_part' => ['nullable', 'string', 'max:255'],
            'radiology_date' => ['required', 'date'],
            'status' => ['nullable', Rule::enum(RadiologyStatus::class)],
            'result' => ['nullable', 'string', 'max:10000'],
            'doctor_note' => ['nullable', 'string', 'max:5000'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp,gif,dcm', 'max:15360'],

            'previous_radiology_id' => ['nullable', 'exists:radiologies,id'],
            'treatment_plan_id' => ['nullable', 'exists:oncology_treatment_plans,id'],
            'assessment_system' => ['nullable', Rule::enum(ResponseAssessmentSystem::class)],
            'recist_category' => ['nullable', Rule::enum(RecistResponse::class)],
            'deauville_score' => ['nullable', 'integer', 'between:1,5'],
            'target_lesions_sum_mm' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'baseline_sum_mm' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'new_lesions_detected' => ['nullable', 'boolean'],
            'doctor_interpretation' => ['nullable', 'string', 'max:5000'],
            'comparison_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = RadiologyType::from($validated['type'])->label().' — '.$validated['radiology_date'];
        }
        $validated['title'] = $title;
        $validated['status'] = $validated['status'] ?? RadiologyStatus::Pending->value;
        $validated['assessment_system'] = $validated['assessment_system'] ?? ResponseAssessmentSystem::Clinical->value;

        $doctorId = current_actor_doctor_id();

        if (! empty($validated['previous_radiology_id'])) {
            $prev = Radiology::whereKey($validated['previous_radiology_id'])
                ->where('doctor_id', $doctorId)
                ->where('patient_id', $patient->id)
                ->first();
            abort_if(! $prev, 403);
        }

        if (! empty($validated['treatment_plan_id'])) {
            $plan = OncologyTreatmentPlan::whereKey($validated['treatment_plan_id'])
                ->where('doctor_id', $doctorId)
                ->where('patient_id', $patient->id)
                ->first();
            abort_if(! $plan, 403);
        }

        $percentChange = null;
        if (isset($validated['target_lesions_sum_mm'], $validated['baseline_sum_mm']) && (float) $validated['baseline_sum_mm'] > 0) {
            $percentChange = round(
                (((float) $validated['target_lesions_sum_mm'] - (float) $validated['baseline_sum_mm']) / (float) $validated['baseline_sum_mm']) * 100,
                2
            );
        }

        DB::transaction(function () use ($request, $patient, $validated, $doctorId, $percentChange) {
            $dto = RadiologyDTO::fromArray([
                'patient_id' => $patient->id,
                'doctor_id' => $doctorId,
                'branch_id' => $patient->branch_id ?? current_branch_id(),
                'type' => $validated['type'],
                'title' => $validated['title'],
                'body_part' => $validated['body_part'] ?? null,
                'radiology_date' => $validated['radiology_date'],
                'result' => $validated['result'] ?? null,
                'notes' => null,
                'status' => $validated['status'],
                'doctor_note' => $validated['doctor_note'] ?? null,
                'files' => $request->file('files', []),
            ]);

            $radiology = $this->radiologyService->createRadiology($dto);

            $assessment = OncologyImagingAssessment::create([
                'doctor_id' => $doctorId,
                'patient_id' => $patient->id,
                'branch_id' => $radiology->branch_id,
                'radiology_id' => $radiology->id,
                'previous_radiology_id' => $validated['previous_radiology_id'] ?? null,
                'treatment_plan_id' => $validated['treatment_plan_id'] ?? null,
                'assessment_system' => $validated['assessment_system'],
                'recist_category' => $validated['recist_category'] ?? null,
                'deauville_score' => $validated['deauville_score'] ?? null,
                'target_lesions_sum_mm' => $validated['target_lesions_sum_mm'] ?? null,
                'baseline_sum_mm' => $validated['baseline_sum_mm'] ?? null,
                'percent_change' => $percentChange,
                'new_lesions_detected' => $request->boolean('new_lesions_detected'),
                'original_report_summary' => $validated['result'] ?? null,
                'doctor_interpretation' => $validated['doctor_interpretation'] ?? null,
                'comparison_notes' => $validated['comparison_notes'] ?? null,
                'assessed_at' => $validated['radiology_date'],
            ]);

            $this->auditService->log('created', $assessment, $patient->id, null, [
                'radiology_id' => $radiology->id,
                'assessment_system' => $assessment->assessment_system->value,
                'recist_category' => $assessment->recist_category?->value,
                'deauville_score' => $assessment->deauville_score,
            ]);
        });

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'imaging'])
            ->with('success', 'تم حفظ تقرير التصوير الطبي وتقييم الاستجابة بنجاح.');
    }

    public function upsertAssessment(Request $request, Radiology $radiology): RedirectResponse
    {
        abort_unless($radiology->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $radiology->patient);

        $validated = $request->validate([
            'previous_radiology_id' => ['nullable', 'exists:radiologies,id'],
            'treatment_plan_id' => ['nullable', 'exists:oncology_treatment_plans,id'],
            'assessment_system' => ['required', Rule::enum(ResponseAssessmentSystem::class)],
            'recist_category' => ['nullable', Rule::enum(RecistResponse::class)],
            'deauville_score' => ['nullable', 'integer', 'between:1,5'],
            'target_lesions_sum_mm' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'baseline_sum_mm' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'new_lesions_detected' => ['nullable', 'boolean'],
            'doctor_interpretation' => ['nullable', 'string', 'max:5000'],
            'comparison_notes' => ['nullable', 'string', 'max:5000'],
            'assessed_at' => ['required', 'date'],
        ]);

        if (! empty($validated['previous_radiology_id'])) {
            abort_if((int) $validated['previous_radiology_id'] === $radiology->id, 422, 'لا يمكن مقارنة التقرير بنفسه.');
            $prev = Radiology::whereKey($validated['previous_radiology_id'])
                ->where('doctor_id', $radiology->doctor_id)
                ->where('patient_id', $radiology->patient_id)
                ->first();
            abort_if(! $prev, 403);
        }

        $percentChange = null;
        if (isset($validated['target_lesions_sum_mm'], $validated['baseline_sum_mm']) && (float) $validated['baseline_sum_mm'] > 0) {
            $percentChange = round(
                (((float) $validated['target_lesions_sum_mm'] - (float) $validated['baseline_sum_mm']) / (float) $validated['baseline_sum_mm']) * 100,
                2
            );
        }

        $assessment = OncologyImagingAssessment::updateOrCreate(
            ['radiology_id' => $radiology->id],
            [
                'doctor_id' => $radiology->doctor_id,
                'patient_id' => $radiology->patient_id,
                'branch_id' => $radiology->branch_id,
                'previous_radiology_id' => $validated['previous_radiology_id'] ?? null,
                'treatment_plan_id' => $validated['treatment_plan_id'] ?? null,
                'assessment_system' => $validated['assessment_system'],
                'recist_category' => $validated['recist_category'] ?? null,
                'deauville_score' => $validated['deauville_score'] ?? null,
                'target_lesions_sum_mm' => $validated['target_lesions_sum_mm'] ?? null,
                'baseline_sum_mm' => $validated['baseline_sum_mm'] ?? null,
                'percent_change' => $percentChange,
                'new_lesions_detected' => $request->boolean('new_lesions_detected'),
                'original_report_summary' => $radiology->result,
                'doctor_interpretation' => $validated['doctor_interpretation'] ?? null,
                'comparison_notes' => $validated['comparison_notes'] ?? null,
                'assessed_at' => $validated['assessed_at'],
            ]
        );

        $this->auditService->log('updated', $assessment, $radiology->patient_id, null, [
            'assessment_system' => $assessment->assessment_system->value,
            'recist_category' => $assessment->recist_category?->value,
            'deauville_score' => $assessment->deauville_score,
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $radiology->patient, 'tab' => 'imaging'])
            ->with('success', 'تم تحديث تقييم الاستجابة العلاجية للتصوير الطبي.');
    }

    public function viewFile(RadiologyFile $radiologyFile): StreamedResponse|RedirectResponse
    {
        $radiology = $radiologyFile->radiology;
        abort_unless($radiology && $radiology->doctor_id === current_actor_doctor_id(), 404);
        abort_unless($radiology->type !== RadiologyType::LabTest, 404);
        Gate::authorize('view', $radiology->patient);

        if (! $radiologyFile->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود.');
        }

        return Storage::disk('local')->response(
            $radiologyFile->file_path,
            $radiologyFile->original_name,
            [
                'Content-Disposition' => 'inline; filename="'.$radiologyFile->original_name.'"',
            ]
        );
    }

    public function downloadFile(RadiologyFile $radiologyFile): StreamedResponse|RedirectResponse
    {
        $radiology = $radiologyFile->radiology;
        abort_unless($radiology && $radiology->doctor_id === current_actor_doctor_id(), 404);
        abort_unless($radiology->type !== RadiologyType::LabTest, 404);
        Gate::authorize('view', $radiology->patient);

        if (! $radiologyFile->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود.');
        }

        $this->auditService->log('file_downloaded', $radiology, $radiology->patient_id, null, [
            'file_id' => $radiologyFile->id,
        ]);

        return Storage::disk('local')->download(
            $radiologyFile->file_path,
            $radiologyFile->original_name
        );
    }

    public function destroy(Radiology $radiology): RedirectResponse
    {
        abort_unless($radiology->doctor_id === current_actor_doctor_id(), 404);
        abort_unless($radiology->type !== RadiologyType::LabTest, 404);
        $patient = $radiology->patient;
        Gate::authorize('update', $patient);

        $this->auditService->log('deleted', $radiology, $patient->id, [
            'title' => $radiology->title,
            'radiology_date' => $radiology->radiology_date?->format('Y-m-d'),
        ]);

        $this->radiologyService->deleteRadiology($radiology);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'imaging'])
            ->with('success', 'تم حذف فحص التصوير وملفاته بنجاح.');
    }
}
