<?php

namespace App\Http\Controllers\Oncology;

use App\Enums\Oncology\AdverseEventAction;
use App\Enums\Oncology\AdverseEventOutcome;
use App\Enums\Oncology\CycleStatus;
use App\Enums\Oncology\LabPanelCategory;
use App\Enums\Oncology\PathologyReportType;
use App\Enums\Oncology\RecistResponse;
use App\Enums\Oncology\ResponseAssessmentSystem;
use App\Enums\Oncology\TreatmentIntent;
use App\Enums\Oncology\TreatmentModality;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Http\Controllers\Controller;
use App\Models\OncologyAuditLog;
use App\Models\OncologyClinicalThreshold;
use App\Models\OncologyPathologyReport;
use App\Models\OncologyProfile;
use App\Models\OncologyProtocol;
use App\Models\Patient;
use App\Services\Oncology\OncologyAuditService;
use App\Services\Oncology\OncologyLabEvaluationService;
use App\Services\Oncology\OncologyTimelineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OncologyPatientController extends Controller
{
    public function __construct(
        protected OncologyLabEvaluationService $labEvaluationService,
        protected OncologyTimelineService $timelineService,
        protected OncologyAuditService $auditService,
    ) {}

    public function show(Request $request, Patient $patient): View
    {
        Gate::authorize('view', $patient);

        $doctorId = current_actor_doctor_id();

        $profile = $patient->oncologyProfile;
        $pathologyReports = $patient->oncologyPathologyReports()
            ->reorder('report_date', 'desc')
            ->orderByDesc('id')
            ->get();
        $treatmentPlans = $patient->oncologyTreatmentPlans()->with(['cycles', 'protocol'])->get();
        $labResults = $patient->oncologyLabResults()
            ->with('treatmentCycle')
            ->reorder('test_date', 'desc')
            ->orderByDesc('id')
            ->take(100)
            ->get();
        $labTrends = $this->labEvaluationService->computeTrendsFromCollection($labResults);
        $radiologies = $patient->radiologies()->with(['files', 'oncologyAssessment.previousRadiology'])->latest('radiology_date')->orderByDesc('id')->get();
        $labDocuments = $radiologies
            ->where('type', RadiologyType::LabTest)
            ->sortByDesc(fn ($r) => $r->radiology_date->format('Y-m-d').'-'.str_pad((string) $r->id, 10, '0', STR_PAD_LEFT))
            ->values();
        $imagingRadiologies = $radiologies
            ->where('type', '!=', RadiologyType::LabTest)
            ->sortByDesc(fn ($r) => $r->radiology_date->format('Y-m-d').'-'.str_pad((string) $r->id, 10, '0', STR_PAD_LEFT))
            ->values();
        $adverseEvents = $patient->oncologyAdverseEvents()
            ->with(['treatmentPlan', 'treatmentCycle'])
            ->reorder('onset_date', 'desc')
            ->orderByDesc('id')
            ->get();
        $aiInsights = $patient->oncologyAiInsights()->take(15)->get();
        $timeline = $this->timelineService->build($patient);
        $auditLogs = OncologyAuditLog::where('patient_id', $patient->id)->latest('created_at')->take(25)->get();

        $protocols = OncologyProtocol::visibleToDoctor($doctorId)->active()->orderBy('name')->get();
        $thresholds = OncologyClinicalThreshold::visibleToDoctor($doctorId)
            ->active()
            ->orderBy('panel_category')
            ->orderBy('test_code')
            ->orderByRaw('CASE WHEN doctor_id IS NULL THEN 1 ELSE 0 END ASC')
            ->get()
            ->unique('test_code')
            ->values();

        $activeTab = (string) $request->query('tab', 'profile');

        return view('oncology.patients.show', [
            'patient' => $patient,
            'profile' => $profile,
            'pathologyReports' => $pathologyReports,
            'treatmentPlans' => $treatmentPlans,
            'labResults' => $labResults,
            'labTrends' => $labTrends,
            'labDocuments' => $labDocuments,
            'imagingRadiologies' => $imagingRadiologies,
            'radiologies' => $radiologies,
            'adverseEvents' => $adverseEvents,
            'aiInsights' => $aiInsights,
            'timeline' => $timeline,
            'auditLogs' => $auditLogs,
            'protocols' => $protocols,
            'thresholds' => $thresholds,
            'activeTab' => $activeTab,
            'treatmentIntents' => TreatmentIntent::cases(),
            'treatmentModalities' => TreatmentModality::cases(),
            'cycleStatuses' => CycleStatus::cases(),
            'pathologyTypes' => PathologyReportType::cases(),
            'labPanels' => LabPanelCategory::cases(),
            'radiologyTypes' => RadiologyType::cases(),
            'radiologyStatuses' => RadiologyStatus::cases(),
            'assessmentSystems' => ResponseAssessmentSystem::cases(),
            'recistResponses' => RecistResponse::cases(),
            'aeOutcomes' => AdverseEventOutcome::cases(),
            'aeActions' => AdverseEventAction::cases(),
        ]);
    }

    public function upsertProfile(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'cancer_type' => ['required', 'string', 'max:255'],
            'primary_site' => ['required', 'string', 'max:255'],
            'icd_o_code' => ['nullable', 'string', 'max:32'],
            'histological_type' => ['nullable', 'string', 'max:255'],
            'tumor_grade' => ['nullable', 'string', 'max:64'],
            'laterality' => ['nullable', 'in:right,left,bilateral,midline,na'],
            'staging_system' => ['required', 'string', 'max:64'],
            'stage_type' => ['nullable', 'in:clinical,pathologic,post_neoadjuvant'],
            'tnm_t' => ['nullable', 'string', 'max:32'],
            'tnm_n' => ['nullable', 'string', 'max:32'],
            'tnm_m' => ['nullable', 'string', 'max:32'],
            'overall_stage' => ['nullable', 'string', 'max:64'],
            'staging_reference' => ['nullable', 'string', 'max:255'],
            'diagnosis_date' => ['nullable', 'date'],
            'staging_date' => ['nullable', 'date'],
            'clinical_history' => ['nullable', 'string', 'max:10000'],
            'allergies' => ['nullable', 'string', 'max:2000'],
            'prior_doxorubicin_mg_m2' => ['nullable', 'numeric', 'between:0,2000'],
            'comorbidities' => ['nullable', 'string', 'max:2000'],
            'has_metastasis' => ['nullable', 'boolean'],
            'metastasis_sites_text' => ['nullable', 'string', 'max:1000'],
            'metastasis_notes' => ['nullable', 'string', 'max:3000'],
            'ecog_score' => ['nullable', 'integer', 'between:0,5'],
            'treatment_intent' => ['nullable', Rule::enum(TreatmentIntent::class)],
            'disease_status' => ['required', 'in:active,remission,progression,recurrence,surveillance,palliative'],
        ]);

        $metastasisSites = array_values(array_filter(array_map(
            'trim',
            preg_split('/[,،\n]+/u', (string) ($validated['metastasis_sites_text'] ?? '')) ?: []
        )));

        $payload = [
            'doctor_id' => current_actor_doctor_id(),
            'patient_id' => $patient->id,
            'branch_id' => $patient->branch_id ?? current_branch_id(),
            'cancer_type' => $validated['cancer_type'],
            'primary_site' => $validated['primary_site'],
            'icd_o_code' => $validated['icd_o_code'] ?? null,
            'histological_type' => $validated['histological_type'] ?? null,
            'tumor_grade' => $validated['tumor_grade'] ?? null,
            'laterality' => $validated['laterality'] ?? null,
            'staging_system' => $validated['staging_system'],
            'stage_type' => $validated['stage_type'] ?? null,
            'tnm_t' => $validated['tnm_t'] ?? null,
            'tnm_n' => $validated['tnm_n'] ?? null,
            'tnm_m' => $validated['tnm_m'] ?? null,
            'overall_stage' => $validated['overall_stage'] ?? null,
            'staging_reference' => $validated['staging_reference'] ?? null,
            'diagnosis_date' => $validated['diagnosis_date'] ?? null,
            'staging_date' => $validated['staging_date'] ?? null,
            'clinical_history' => $validated['clinical_history'] ?? null,
            'has_metastasis' => $request->boolean('has_metastasis'),
            'metastasis_sites' => $metastasisSites ?: null,
            'metastasis_notes' => $validated['metastasis_notes'] ?? null,
            'ecog_score' => $validated['ecog_score'] ?? null,
            'treatment_intent' => $validated['treatment_intent'] ?? null,
            'disease_status' => $validated['disease_status'],
        ];

        DB::transaction(function () use ($patient, $payload) {
            $existing = $patient->oncologyProfile;

            if ($existing) {
                $old = $existing->only(['overall_stage', 'tnm_t', 'tnm_n', 'tnm_m', 'disease_status', 'staging_system']);
                $stageChanged = $old['overall_stage'] !== $payload['overall_stage']
                    || $old['tnm_t'] !== $payload['tnm_t']
                    || $old['tnm_n'] !== $payload['tnm_n']
                    || $old['tnm_m'] !== $payload['tnm_m'];

                if ($stageChanged) {
                    $history = $existing->staging_history ?? [];
                    $history[] = [
                        'date' => now()->toDateString(),
                        'staging_system' => $old['staging_system'],
                        'tnm' => trim(implode(' ', array_filter([$old['tnm_t'], $old['tnm_n'], $old['tnm_m']]))),
                        'overall_stage' => $old['overall_stage'],
                        'recorded_by' => current_user()?->name,
                    ];
                    $payload['staging_history'] = $history;
                }

                $existing->update($payload);
                $this->auditService->log('updated', $existing, $patient->id, $old, $payload);
            } else {
                $profile = OncologyProfile::create($payload);
                $this->auditService->log('created', $profile, $patient->id, null, $payload);
            }
        });

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'profile'])
            ->with('success', 'تم حفظ الملف الطبي للأورام بنجاح.');
    }

    public function storePathologyReport(Request $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $validated = $request->validate([
            'report_type' => ['required', Rule::enum(PathologyReportType::class)],
            'title' => ['nullable', 'string', 'max:255', 'required_without:report_file'],
            'specimen_site' => ['nullable', 'string', 'max:255'],
            'lab_name' => ['nullable', 'string', 'max:255'],
            'pathologist_name' => ['nullable', 'string', 'max:255'],
            'accession_number' => ['nullable', 'string', 'max:100'],
            'specimen_date' => ['nullable', 'date'],
            'report_date' => ['required', 'date'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'findings' => ['nullable', 'string', 'max:15000'],
            'ihc_markers_text' => ['nullable', 'string', 'max:5000'],
            'molecular_markers_text' => ['nullable', 'string', 'max:5000'],
            'doctor_interpretation' => ['nullable', 'string', 'max:5000'],
            'report_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,gif', 'max:15360'],
        ]);

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $typeLabel = PathologyReportType::from($validated['report_type'])->label();
            $title = $typeLabel.' — '.$validated['report_date'];
        }
        $validated['title'] = $title;

        $filePath = null;
        $originalName = null;
        $mimeType = null;
        $fileSize = null;

        if ($request->hasFile('report_file')) {
            $file = $request->file('report_file');
            $doctorId = current_actor_doctor_id();
            $filePath = $file->store("oncology/pathology/{$doctorId}/{$patient->id}", 'local');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();
        }

        $report = DB::transaction(function () use ($patient, $validated, $filePath, $originalName, $mimeType, $fileSize) {
            $report = OncologyPathologyReport::create([
                'doctor_id' => current_actor_doctor_id(),
                'patient_id' => $patient->id,
                'branch_id' => $patient->branch_id ?? current_branch_id(),
                'oncology_profile_id' => $patient->oncologyProfile?->id,
                'report_type' => $validated['report_type'],
                'title' => $validated['title'],
                'specimen_site' => $validated['specimen_site'] ?? null,
                'lab_name' => $validated['lab_name'] ?? null,
                'pathologist_name' => $validated['pathologist_name'] ?? null,
                'accession_number' => $validated['accession_number'] ?? null,
                'specimen_date' => $validated['specimen_date'] ?? null,
                'report_date' => $validated['report_date'],
                'summary' => $validated['summary'] ?? null,
                'findings' => $validated['findings'] ?? null,
                'ihc_markers' => $this->parseMarkerLines($validated['ihc_markers_text'] ?? '', 'ihc'),
                'molecular_markers' => $this->parseMarkerLines($validated['molecular_markers_text'] ?? '', 'molecular'),
                'doctor_interpretation' => $validated['doctor_interpretation'] ?? null,
                'file_path' => $filePath,
                'original_file_name' => $originalName,
                'file_mime_type' => $mimeType,
                'file_size' => $fileSize,
            ]);

            $this->auditService->log('created', $report, $patient->id, null, [
                'report_type' => $report->report_type->value,
                'title' => $report->title,
                'has_file' => $filePath !== null,
            ]);

            return $report;
        });

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'pathology'])
            ->with('success', "تم حفظ التقرير ({$report->title}) بنجاح.");
    }

    public function viewPathologyFile(OncologyPathologyReport $report): StreamedResponse|RedirectResponse
    {
        abort_unless($report->doctor_id === current_actor_doctor_id(), 404);
        Gate::authorize('view', $report->patient);

        if (! $report->hasFile()) {
            return back()->with('error', 'الملف غير متوفر.');
        }

        return Storage::disk('local')->response(
            $report->file_path,
            $report->original_file_name,
            [
                'Content-Disposition' => 'inline; filename="'.$report->original_file_name.'"',
            ]
        );
    }

    public function downloadPathologyFile(OncologyPathologyReport $report): StreamedResponse|RedirectResponse
    {
        abort_unless($report->doctor_id === current_actor_doctor_id(), 403);
        Gate::authorize('view', $report->patient);

        if (! $report->hasFile()) {
            return back()->with('error', 'الملف غير متوفر.');
        }

        $this->auditService->log('file_downloaded', $report, $report->patient_id);

        return Storage::disk('local')->download($report->file_path, $report->original_file_name);
    }

    public function destroyPathologyReport(OncologyPathologyReport $report): RedirectResponse
    {
        abort_unless($report->doctor_id === current_actor_doctor_id(), 403);
        $patient = $report->patient;
        Gate::authorize('update', $patient);

        if ($report->file_path) {
            Storage::disk('local')->delete($report->file_path);
        }

        $this->auditService->log('deleted', $report, $patient->id, ['title' => $report->title]);
        $report->delete();

        return redirect()
            ->route('oncology.patients.show', ['patient' => $patient, 'tab' => 'pathology'])
            ->with('success', 'تم حذف التقرير بنجاح.');
    }

    /**
     * Parse lines formatted as: Marker | Result/Status | Extra/Percentage | Notes
     *
     * @return list<array<string, ?string>>
     */
    protected function parseMarkerLines(string $text, string $kind): array
    {
        $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []));
        $markers = [];

        foreach ($lines as $line) {
            $parts = array_map('trim', explode('|', $line));
            if ($parts[0] === '') {
                continue;
            }

            if ($kind === 'ihc') {
                $markers[] = [
                    'marker' => $parts[0],
                    'result' => $parts[1] ?? null,
                    'percentage' => $parts[2] ?? null,
                    'notes' => $parts[3] ?? null,
                ];
            } else {
                $markers[] = [
                    'marker' => $parts[0],
                    'status' => $parts[1] ?? null,
                    'variant' => $parts[2] ?? null,
                    'notes' => $parts[3] ?? null,
                ];
            }
        }

        return $markers;
    }
}
