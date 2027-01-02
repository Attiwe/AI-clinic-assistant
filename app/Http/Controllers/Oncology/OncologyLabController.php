<?php

namespace App\Http\Controllers\Oncology;

use App\DTOs\RadiologyDTO;
use App\Enums\Oncology\LabPanelCategory;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Http\Controllers\Controller;
use App\Models\OncologyLabResult;
use App\Models\OncologyTreatmentCycle;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use App\Services\Oncology\OncologyAuditService;
use App\Services\Oncology\OncologyLabEvaluationService;
use App\Services\RadiologyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OncologyLabController extends Controller
{
    public function __construct(
        protected OncologyLabEvaluationService $labEvaluationService,
        protected OncologyAuditService $auditService,
        protected RadiologyService $radiologyService,
    ) {}

    /**
     * Upload one or more lab result images/PDFs reusing the private Radiology storage.
     */
    public function storeImages(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'max:15360'],
            'test_date' => ['required', 'date'],
            'title' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'files.required' => 'يرجى اختيار صورة أو ملف تحليل واحد على الأقل.',
            'files.*.mimes' => 'الأنواع المسموحة: JPG, PNG, WebP, GIF, PDF.',
            'files.*.max' => 'الحد الأقصى لحجم الملف 15 ميجابايت.',
        ]);

        $doctorId = current_actor_doctor_id();
        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = 'تحاليل مخبرية — '.$validated['test_date'];
        }

        $dto = RadiologyDTO::fromArray([
            'patient_id' => $patient->id,
            'doctor_id' => $doctorId,
            'branch_id' => $patient->branch_id ?? current_branch_id(),
            'type' => RadiologyType::LabTest->value,
            'title' => $title,
            'radiology_date' => $validated['test_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => RadiologyStatus::Pending->value,
            'files' => $request->file('files', []),
        ]);

        $radiology = $this->radiologyService->createRadiology($dto);

        $this->auditService->log('file_uploaded', $radiology, $patient->id, null, [
            'type' => RadiologyType::LabTest->value,
            'title' => $radiology->title,
            'files_count' => $radiology->files->count(),
            'test_date' => $validated['test_date'],
        ]);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'labs'])
            ->with('success', 'تم رفع صور التحاليل وحفظها مرتبة من الأحدث للأقدم.');
    }

    public function viewFile(RadiologyFile $radiologyFile): StreamedResponse|RedirectResponse
    {
        $radiology = $radiologyFile->radiology;
        abort_unless($radiology && $radiology->doctor_id === current_actor_doctor_id(), 404);
        abort_unless($radiology->type === RadiologyType::LabTest, 404);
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
        abort_unless($radiology->type === RadiologyType::LabTest, 404);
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

    public function destroyImages(Radiology $radiology): RedirectResponse
    {
        abort_unless($radiology->doctor_id === current_actor_doctor_id(), 404);
        abort_unless($radiology->type === RadiologyType::LabTest, 404);
        $patient = $radiology->patient;
        Gate::authorize('update', $patient);

        $this->auditService->log('deleted', $radiology, $patient->id, [
            'title' => $radiology->title,
            'test_date' => $radiology->radiology_date?->format('Y-m-d'),
        ]);

        $this->radiologyService->deleteRadiology($radiology);

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'labs'])
            ->with('success', 'تم حذف مرفقات التحليل بنجاح.');
    }

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'panel_category' => ['required', Rule::enum(LabPanelCategory::class)],
            'test_code' => ['required', 'string', 'max:64'],
            'test_name' => ['required', 'string', 'max:255'],
            'value_numeric' => ['required', 'numeric'],
            'unit' => ['nullable', 'string', 'max:32'],
            'test_date' => ['required', 'date'],
            'lab_name' => ['nullable', 'string', 'max:255'],
            'lab_ref_min' => ['nullable', 'numeric'],
            'lab_ref_max' => ['nullable', 'numeric'],
            'treatment_cycle_id' => ['nullable', 'exists:oncology_treatment_cycles,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $doctorId = current_actor_doctor_id();

        if (! empty($validated['treatment_cycle_id'])) {
            $cycle = OncologyTreatmentCycle::whereKey($validated['treatment_cycle_id'])
                ->where('doctor_id', $doctorId)
                ->where('patient_id', $patient->id)
                ->first();
            abort_if(! $cycle, 403);
        }

        $evaluation = $this->labEvaluationService->evaluate(
            $doctorId,
            $validated['test_code'],
            (float) $validated['value_numeric'],
            isset($validated['lab_ref_min']) ? (float) $validated['lab_ref_min'] : null,
            isset($validated['lab_ref_max']) ? (float) $validated['lab_ref_max'] : null,
            $validated['unit'] ?? null,
        );

        $lab = OncologyLabResult::create([
            'doctor_id' => $doctorId,
            'patient_id' => $patient->id,
            'branch_id' => $patient->branch_id ?? current_branch_id(),
            'treatment_cycle_id' => $validated['treatment_cycle_id'] ?? null,
            'threshold_id' => $evaluation['threshold_id'],
            'panel_category' => $validated['panel_category'],
            'test_code' => strtoupper(trim($validated['test_code'])),
            'test_name' => $validated['test_name'],
            'value_numeric' => $validated['value_numeric'],
            'unit' => $evaluation['unit'],
            'test_date' => $validated['test_date'],
            'lab_name' => $validated['lab_name'] ?? null,
            'lab_ref_min' => $validated['lab_ref_min'] ?? null,
            'lab_ref_max' => $validated['lab_ref_max'] ?? null,
            'flag' => $evaluation['flag']->value,
            'alert_message' => $evaluation['alert_message'],
            'threshold_reference' => $evaluation['threshold_reference'],
            'requires_doctor_review' => $evaluation['requires_doctor_review'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->auditService->log('created', $lab, $patient->id, null, [
            'test_code' => $lab->test_code,
            'value_numeric' => (float) $lab->value_numeric,
            'flag' => $lab->flag->value,
        ]);

        $msg = $lab->requires_doctor_review
            ? 'تم تسجيل النتيجة المخبرية مع إطلاق تنبيه سريري يتطلب مراجعة الطبيب.'
            : 'تم تسجيل النتيجة المخبرية بنجاح.';

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'labs'])
            ->with('success', $msg);
    }

    public function markReviewed(Request $request, OncologyLabResult $labResult): RedirectResponse|JsonResponse
    {
        abort_unless($labResult->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('update', $labResult->patient);

        $labResult->update([
            'requires_doctor_review' => false,
            'reviewed_at' => now(),
            'reviewed_by_name' => current_user()?->name,
        ]);

        $this->auditService->log('reviewed', $labResult, $labResult->patient_id, null, [
            'reviewed_by' => current_user()?->name,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'تم توثيق مراجعة الطبيب للنتيجة المخبرية.']);
        }

        return back()->with('success', 'تم توثيق مراجعة الطبيب للنتيجة المخبرية.');
    }

    public function destroy(OncologyLabResult $labResult): RedirectResponse
    {
        abort_unless($labResult->doctor_id === current_actor_doctor_id(), 403);
        $patient = $labResult->patient;
        Gate::authorize('update', $patient);

        $this->auditService->log('deleted', $labResult, $patient->id, [
            'test_code' => $labResult->test_code,
            'value_numeric' => (float) $labResult->value_numeric,
        ]);
        $labResult->delete();

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'labs'])
            ->with('success', 'تم حذف النتيجة المخبرية.');
    }
}
