<?php

namespace App\Http\Controllers;

use App\Actions\GeneratePatientRiskAnalysis;
use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\AppointmentDTO;
use App\DTOs\PatientDTO;
use App\DTOs\RadiologyDTO;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Jobs\GenerateAISummaryJob;
use App\Jobs\SendAiSummaryViaWhatsAppJob;
use App\Models\Patient;
use App\Services\AppointmentService;
use App\Services\CsvExportService;
use App\Services\PatientPortalTokenService;
use App\Services\PatientService;
use App\Services\RadiologyService;
use App\Support\CurrentBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PatientController extends Controller
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository,
        protected PatientService $patientService,
        protected CsvExportService $csvExportService
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        $searchTerm = $request->query('search');
        [$filter, $appointmentStatus] = $this->validateFilters($request);

        $doctorId = current_actor_doctor_id();

        if ($searchTerm) {
            $patients = $this->patientRepository->searchForDoctor($doctorId, $searchTerm, 9, $filter, $appointmentStatus);
        } else {
            $patients = $this->patientRepository->paginateForDoctor($doctorId, 9, $filter, $appointmentStatus);
        }

        if ($request->ajax()) {
            return view('patients.partials.table', compact('patients', 'filter', 'searchTerm', 'appointmentStatus'))->render();
        }

        return view('patients.index', compact('patients', 'filter', 'searchTerm', 'appointmentStatus'));
    }

    public function create()
    {
        Gate::authorize('create', Patient::class);

        return view('patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        Gate::authorize('create', Patient::class);

        $validated = $request->validated();
        $validated['doctor_id'] = current_actor_doctor_id();

        $dto = PatientDTO::fromArray($validated);

        DB::beginTransaction();
        try {
            $patient = $this->patientService->createPatient($dto);

            // Optionally create an appointment if requested
            if ($request->boolean('has_appointment')) {
                app(AppointmentService::class)->createAppointment(AppointmentDTO::fromArray([
                    'doctor_id' => current_actor_doctor_id(),
                    'patient_id' => $patient->id,
                    'appointment_date' => $validated['appointment_date'],
                    'appointment_time' => $validated['appointment_time'],
                    'type' => $validated['appointment_type'],
                    'notes' => $validated['appointment_notes'] ?? null,
                    'chief_complaint' => $validated['appointment_chief_complaint'] ?? null,
                ]));
            }

            // Optionally create a radiology record if requested
            if ($request->boolean('has_radiology')) {
                app(RadiologyService::class)->store(RadiologyDTO::fromArray([
                    'doctor_id' => current_actor_doctor_id(),
                    'patient_id' => $patient->id,
                    'type' => $validated['radiology_type'],
                    'title' => $validated['radiology_title'],
                    'body_part' => $validated['radiology_body_part'] ?? null,
                    'date' => $validated['radiology_date'],
                    'result' => $validated['radiology_result'] ?? null,
                    'notes' => $validated['radiology_notes'] ?? null,
                    'status' => $validated['radiology_status'],
                ]), $request->file('radiology_files') ?? []);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Patient creation failed', ['error' => $e->getMessage()]);
            throw $e;
        }

        return redirect()->route('appointments.create', ['patient_id' => $patient->id])->with('success', 'تم إضافة المريض بنجاح. يمكنك الآن حجز موعد له.');
    }

    public function show(Patient $patient)
    {
        Gate::authorize('view', $patient);

        $doctorId = current_actor_doctor_id();

        // Eager-load only what the view actually uses
        $patient->load([
            'conditions',
            'medicalInfo',
            'appointments',
            'aiSummaries' => fn ($q) => $q->latest('created_at')->limit(1),
            'aiConversations' => fn ($q) => $q->latest('created_at')->limit(10),
        ]);

        // Use loadCount for badge/counter display — no data fetched, just counts
        $patient->loadCount(['prescriptions', 'radiologies']);

        // Targeted limited queries — only fetch what the view actually displays
        $recentPrescriptions = $patient->prescriptions()
            ->latest('prescription_date')
            ->limit(10)
            ->get();

        $recentRadiologies = $patient->radiologies()
            ->with(['files', 'doctor'])
            ->latest('radiology_date')
            ->limit(15)
            ->get();

        $aiSummary = $patient->aiSummaries->first();

        // Resolve branch specialty once — remove all duplicate calls from Blade
        $currentBranchSpecialty = app(CurrentBranch::class)->branch()?->specialty;

        // Get the latest follow-up for this patient under this doctor
        $latestFollowUp = $patient->followUps()
            ->where('doctor_id', $doctorId)
            ->latest('id')
            ->first();

        // Active checkup (for the "كشف" button: pending examination scheduled or confirmed)
        $pendingCheckup = $patient->appointments
            ->first(fn ($apt) => $apt->appointment_date?->isToday() && in_array($apt->status, ['scheduled', 'confirmed']))
            ?? $patient->appointments
                ->first(fn ($apt) => in_array($apt->status, ['scheduled', 'confirmed']));

        // Predictive Clinical Risk Assessment
        $predictiveRiskAssessment = $patient->predictiveRiskAssessments()
            ->where('status', 'active')
            ->latest('id')
            ->first();

        // Only generate auto-assessment if missing and the patient has sufficient clinical data
        if (! $predictiveRiskAssessment && ($patient->appointments->isNotEmpty() || $patient->prescriptions_count > 0 || $patient->radiologies_count > 0)) {
            try {
                $predictiveRiskAssessment = app(GeneratePatientRiskAnalysis::class)->execute($patient);
            } catch (\Throwable $e) {
                Log::warning('Auto predictive risk generation skipped: '.$e->getMessage());
            }
        }

        // Precompute risk findings and counts to avoid heavy collect() calls in Blade
        $assessmentRisks = array_values($predictiveRiskAssessment?->risk_findings ?? []);
        $assessmentTrends = array_values($predictiveRiskAssessment?->biomarker_trends ?? []);
        $highRisksCount = 0;
        $modRisksCount = 0;
        foreach ($assessmentRisks as $r) {
            if (($r['risk_level'] ?? '') === 'high') {
                $highRisksCount++;
            } elseif (($r['risk_level'] ?? '') === 'moderate') {
                $modRisksCount++;
            }
        }

        // Precompute allergies and chronic diseases
        $allergiesList = $patient->all_allergies;
        $chronicList = $patient->all_chronic_diseases;

        // Flatten AI conversation messages once in PHP instead of nested loops in Blade
        $conversations = $patient->aiConversations->sortBy('created_at');
        $latestConversation = $conversations->last();
        $allAiMessages = [];
        foreach ($conversations as $conv) {
            if (is_array($conv->messages)) {
                foreach ($conv->messages as $msg) {
                    $allAiMessages[] = $msg;
                }
            }
        }

        $viewData = compact(
            'patient',
            'aiSummary',
            'predictiveRiskAssessment',
            'recentPrescriptions',
            'recentRadiologies',
            'currentBranchSpecialty',
            'latestFollowUp',
            'pendingCheckup',
            'assessmentRisks',
            'assessmentTrends',
            'highRisksCount',
            'modRisksCount',
            'allergiesList',
            'chronicList',
            'allAiMessages',
            'latestConversation'
        );

        // Pre-compute specialty-specific data to avoid duplicate queries
        if ($currentBranchSpecialty?->isDental()) {
            $doctorTeeth = $patient->dentalTeeth()
                ->where('doctor_id', $doctorId)
                ->get(['id', 'condition']);

            $viewData['dentalCount'] = $doctorTeeth->count();
            $viewData['needsTreatment'] = $doctorTeeth
                ->whereNotIn('condition', ['healthy', 'filled', 'crown', 'implant'])
                ->count();

            $viewData['orthoCase'] = $patient->orthodonticCases()
                ->where('doctor_id', $doctorId)
                ->first();
        }

        if ($currentBranchSpecialty?->isPhysio()) {
            $doctorPhysioSessions = $patient->physioSessions()
                ->where('doctor_id', $doctorId)
                ->get();

            $viewData['sessionCount'] = $doctorPhysioSessions->count();
            $viewData['lastSession'] = $doctorPhysioSessions->sortByDesc('session_number')->first();
        }

        if ($currentBranchSpecialty?->isNutrition()) {
            $doctorNutritionSessions = $patient->nutritionSessions()
                ->where('doctor_id', $doctorId)
                ->get();

            $viewData['nutritionSessionCount'] = $doctorNutritionSessions->count();
            $viewData['lastNutritionSession'] = $doctorNutritionSessions->sortByDesc('session_number')->first();
        }

        if ($currentBranchSpecialty?->isOncology() || $patient->oncologyProfile()->exists()) {
            $viewData['oncologyProfile'] = $patient->oncologyProfile;
            $viewData['oncologyActivePlansCount'] = $patient->oncologyTreatmentPlans()->where('status', 'active')->count();
            $viewData['oncologyPendingLabsCount'] = $patient->oncologyLabResults()->where('requires_doctor_review', true)->whereNull('reviewed_at')->count();
        }

        return view('patients.show', $viewData);
    }

    public function edit(Patient $patient)
    {
        Gate::authorize('update', $patient);

        $patient->load(['conditions', 'medicalInfo']);

        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        Gate::authorize('update', $patient);

        $validated = $request->validated();
        $validated['doctor_id'] = current_actor_doctor_id();

        $dto = PatientDTO::fromArray($validated);
        $this->patientService->updatePatient($patient, $dto);

        return redirect()->route('patients.show', $patient)->with('success', 'تم تحديث بيانات المريض بنجاح.');
    }

    public function destroy(Patient $patient)
    {
        Gate::authorize('delete', $patient);

        $this->patientRepository->delete($patient);

        return redirect()->route('patients.index')->with('success', 'تم نقل المريض إلى الأرشيف بنجاح.');
    }

    public function restore(Request $request, $id)
    {
        Gate::authorize('viewAny', Patient::class);

        $this->patientRepository->restore($id, current_actor_doctor_id());

        return redirect()->route('patients.index', ['filter' => 'archived'])->with('success', 'تم استعادة المريض بنجاح.');
    }

    public function forceDelete(Request $request, $id)
    {
        Gate::authorize('viewAny', Patient::class);

        $this->patientRepository->forceDelete($id, current_actor_doctor_id());

        return redirect()->route('patients.index', ['filter' => 'archived'])->with('success', 'تم حذف المريض نهائياً.');
    }

    public function flag(Request $request, Patient $patient)
    {
        Gate::authorize('update', $patient);

        $request->validate(['reason' => 'nullable|string|max:255']);

        $patient->update([
            'is_flagged' => true,
            'flag_reason' => $request->input('reason'),
        ]);

        return back()->with('success', 'تم وضع علامة تنبيه على المريض.');
    }

    public function unflag(Request $request, Patient $patient)
    {
        Gate::authorize('update', $patient);

        $patient->update([
            'is_flagged' => false,
            'flag_reason' => null,
        ]);

        return back()->with('success', 'تم إزالة علامة التنبيه عن المريض.');
    }

    public function refreshAiSummary(Request $request, Patient $patient)
    {
        Gate::authorize('view', $patient);

        try {
            GenerateAISummaryJob::dispatch($patient);
        } catch (\Throwable $e) {
            Log::error('AI Summary refresh failed', ['patient' => $patient->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'فشل إنشاء الملخص الذكي: '.$e->getMessage());
        }

        return back()->with('success', 'جاري إنشاء الملخص الذكي، سيظهر خلال لحظات.');
    }

    public function sendSummaryToWhatsapp(Request $request, Patient $patient)
    {
        Gate::authorize('view', $patient);

        $latestSummary = $patient->aiSummaries()->latest()->first();

        if (! $latestSummary) {
            return back()->with('error', 'لا يوجد ملخص ذكي لإرساله.');
        }

        SendAiSummaryViaWhatsAppJob::dispatch($patient, $latestSummary, current_doctor());

        return back()->with('success', 'جاري إرسال الملخص الذكي عبر واتساب في الخلفية.');
    }

    /**
     * Export patients list as CSV file (for Excel).
     */
    public function exportCsv(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        [$filter, $appointmentStatus] = $this->validateFilters($request);
        $search = $request->query('search');

        $patients = $this->patientRepository->getFilteredForDoctor(current_actor_doctor_id(), $filter, $appointmentStatus, $search);

        return $this->csvExportService->export(
            $patients,
            [
                'الاسم',
                'الهاتف',
                'العمر',
                'الجنس',
                'فصيلة الدم',
                'الموقع',
                'العنوان',
                'الرقم القومي',
                'ملاحظات',
                'تاريخ التسجيل',
            ],
            function ($patient) {
                return [
                    $patient->name,
                    $patient->phone,
                    $patient->computed_age,
                    $patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : ''),
                    $patient->blood_type,
                    $patient->location,
                    $patient->address,
                    $patient->national_id,
                    $patient->notes,
                    $patient->created_at->format('Y-m-d'),
                ];
            },
            'patients_'.date('Y-m-d').'.csv'
        );
    }

    public function exportPdf(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        [$filter, $appointmentStatus] = $this->validateFilters($request);
        $searchTerm = $request->query('search');

        $patients = $this->patientRepository->getFilteredForDoctor(current_actor_doctor_id(), $filter, $appointmentStatus, $searchTerm);
        $doctor = current_doctor();

        return view('patients.export-pdf', compact('patients', 'filter', 'appointmentStatus', 'searchTerm', 'doctor'));
    }

    /**
     * Quick-store a patient (AJAX endpoint used from other forms like appointments).
     */
    public function quickStore(Request $request)
    {
        Gate::authorize('create', Patient::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'age' => 'nullable|integer|min:0|max:150',
            'gender' => 'nullable|in:male,female',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address' => 'required|string|max:255',
            'referred_by_doctor' => 'nullable|string|max:255',
        ], [
            'name.required' => 'اسم المريض مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'address.required' => 'العنوان بالتفصيل مطلوب.',
        ]);

        $conditions = [];
        if ($request->filled('chronic_diseases')) {
            $diseases = array_filter(array_map('trim', explode(',', $request->input('chronic_diseases'))));
            foreach ($diseases as $disease) {
                $conditions[] = ['type' => 'chronic_disease', 'value' => $disease];
            }
        }
        if ($request->filled('allergies')) {
            $allergiesList = array_filter(array_map('trim', explode(',', $request->input('allergies'))));
            foreach ($allergiesList as $allergy) {
                $conditions[] = ['type' => 'allergy', 'value' => $allergy];
            }
        }

        $validated['doctor_id'] = current_actor_doctor_id();
        $validated['conditions'] = $conditions;

        $dto = PatientDTO::fromArray($validated);
        $patient = $this->patientService->createPatient($dto);

        return response()->json([
            'success' => true,
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->name,
                'phone' => $patient->phone,
            ],
        ]);
    }

    /**
     * Validate and extract filter + appointment_status from the request.
     *
     * @return array{string, ?string}
     */
    private function validateFilters(Request $request): array
    {
        $filter = $request->query('filter', 'all');
        $allowedFilters = ['archived', 'all', 'imported', 'today'];
        if (! in_array($filter, $allowedFilters)) {
            $filter = 'all';
        }

        $appointmentStatus = null;

        return [$filter, $appointmentStatus];
    }

    /**
     * Generate or regenerate the patient's portal link.
     */
    public function generatePortalLink(Patient $patient)
    {
        Gate::authorize('update', $patient);

        $tokenService = app(PatientPortalTokenService::class);
        $token = $tokenService->ensureToken($patient);

        $portalUrl = route('patient-portal.show', $token);

        return back()->with('success', 'تم إنشاء رابط الملف الطبي بنجاح.')
            ->with('portal_url', $portalUrl);
    }

    /**
     * Revoke the patient's portal link.
     */
    public function revokePortalLink(Patient $patient)
    {
        Gate::authorize('update', $patient);

        $tokenService = app(PatientPortalTokenService::class);
        $tokenService->revokeToken($patient);

        return back()->with('success', 'تم إلغاء رابط الملف الطبي.');
    }
}
