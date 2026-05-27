<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\PatientDTO;
use App\Http\Requests\StorePatientRequest;
use App\Jobs\GenerateAISummaryJob;
use App\Models\Patient;
use App\Services\PatientService;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PatientController extends Controller
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository,
        protected PatientService $patientService
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        $searchTerm = $request->query('search');
        $filter = $request->query('filter', 'active');
        if (! in_array($filter, ['active', 'archived', 'all', 'imported'])) {
            $filter = 'active';
        }

        $appointmentStatus = $request->query('status');
        if (! in_array($appointmentStatus, ['completed', 'scheduled', 'cancelled', 'missed'])) {
            $appointmentStatus = null;
        }

        $doctorId = auth()->id();

        if ($searchTerm) {
            $patients = $this->patientRepository->searchForDoctor($doctorId, $searchTerm, 15, $filter, $appointmentStatus);
        } else {
            $patients = $this->patientRepository->paginateForDoctor($doctorId, 15, $filter, $appointmentStatus);
        }

        if ($request->ajax()) {
            return view('patients.partials.table', compact('patients', 'searchTerm', 'filter', 'appointmentStatus'))->render();
        }

        return view('patients.index', compact('patients', 'searchTerm', 'filter', 'appointmentStatus'));
    }

    public function create()
    {
        Gate::authorize('create', Patient::class);

        return view('patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        Gate::authorize('create', Patient::class);

        $dto = PatientDTO::fromArray($request->validated());
        $this->patientService->createPatient($dto);

        return redirect()->route('patients.index')->with('success', 'تمت إضافة المريض بنجاح.');
    }

    public function show(Patient $patient)
    {
        Gate::authorize('view', $patient);
        $patient->load(['conditions', 'medicalInfo', 'prescriptions', 'appointments' => function ($q) {
            $q->orderBy('appointment_date', 'desc')->take(5);
        }]);

        $aiSummary = $patient->aiSummaries()->latest()->first();

        return view('patients.show', compact('patient', 'aiSummary'));
    }

    public function edit(Patient $patient)
    {
        Gate::authorize('update', $patient);
        $patient->load(['conditions', 'medicalInfo']);

        return view('patients.edit', compact('patient'));
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        Gate::authorize('update', $patient);

        $dto = PatientDTO::fromArray($request->validated());
        $this->patientService->updatePatient($patient, $dto);

        return redirect()->route('patients.show', $patient)->with('success', 'تم تحديث بيانات المريض بنجاح.');
    }

    public function destroy(Request $request, Patient $patient)
    {
        Gate::authorize('delete', $patient);

        $reason = $request->input('archive_reason', 'أرشفة روتينية بواسطة الطبيب');
        $patient->update(['archive_reason' => $reason]);

        $this->patientRepository->delete($patient);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم نقل المريض إلى الأرشيف بنجاح.',
            ]);
        }

        return redirect()->route('patients.index')->with('success', 'تم نقل المريض إلى الأرشيف بنجاح.');
    }

    public function restore(Request $request, $id)
    {
        // First retrieve the soft deleted patient
        $patient = Patient::onlyTrashed()->where('doctor_id', auth()->id())->findOrFail($id);

        // Authorize using the update policy since it represents editing/restoring the patient
        Gate::authorize('update', $patient);

        $this->patientRepository->restore($id, auth()->id());

        return redirect()->route('patients.index', ['filter' => 'archived'])->with('success', 'تم استعادة المريض بنجاح.');
    }

    public function forceDelete(Request $request, $id)
    {
        // First retrieve the soft deleted patient
        $patient = Patient::onlyTrashed()->where('doctor_id', auth()->id())->findOrFail($id);

        // Authorize using the delete policy
        Gate::authorize('delete', $patient);

        $this->patientRepository->forceDelete($id, auth()->id());

        return redirect()->route('patients.index', ['filter' => 'archived'])->with('success', 'تم حذف المريض نهائياً.');
    }

    public function flag(Request $request, Patient $patient)
    {
        Gate::authorize('update', $patient);

        $request->validate(['reason' => 'required|string|max:255']);
        $this->patientService->flagPatient($patient, $request->reason);

        return back()->with('success', 'تم وضع علامة متابعة على المريض.');
    }

    public function unflag(Patient $patient)
    {
        Gate::authorize('update', $patient);

        $this->patientService->unflagPatient($patient);

        return back()->with('success', 'تم إزالة علامة المتابعة عن المريض.');
    }

    public function refreshAiSummary(Patient $patient)
    {
        Gate::authorize('update', $patient);

        // Dispatch the job
        GenerateAISummaryJob::dispatch($patient);

        return back()->with('success', 'جاري تحديث الملخص الذكي في الخلفية...');
    }

    public function sendSummaryToWhatsapp(Patient $patient)
    {
        Gate::authorize('view', $patient);

        $summary = $patient->aiSummaries()->latest()->first();

        if (! $summary) {
            return back()->with('error', 'لا يوجد ملخص متاح لإرساله حالياً. يرجى إنشاء ملخص أولاً.');
        }

        $doctor = auth()->user();

        if (! $doctor->whatsapp_phone_number_id || ! $doctor->whatsapp_access_token) {
            return back()->with('error', 'يرجى ضبط إعدادات WhatsApp Cloud API في صفحة الإعدادات أولاً.');
        }

        try {
            $whatsAppService = WhatsAppDriverFactory::forDoctor($doctor);

            $message = "📄 *ملخص طبي ذكي للمريض: {$patient->name}*\n\n";
            $message .= "✅ *الحالة:* {$summary->summary}\n\n";

            if ($summary->risk_factors) {
                $message .= '⚠️ *عوامل الخطورة:* '.implode(', ', (array) $summary->risk_factors)."\n\n";
            }

            $message .= "💡 *توصيات الذكاء الاصطناعي:* {$summary->recommendations}\n\n";
            $message .= "--- \nتم الإرسال عبر نظام العيادة الذكي.";

            $targetPhone = $doctor->doctor_phone ?: $patient->phone;
            $whatsAppService->sendText($targetPhone, $message);

            $successMsg = $doctor->doctor_phone
                ? 'تم إرسال الملخص الطبي إلى رقم الدكتور عبر واتساب بنجاح (وضع التجربة).'
                : 'تم إرسال الملخص الطبي للمريض عبر واتساب بنجاح.';

            return back()->with('success', $successMsg);
        } catch (\Exception $e) {
            Log::error('WhatsApp Send Summary Error: '.$e->getMessage());

            return back()->with('error', 'فشل في إرسال الرسالة: '.$e->getMessage());
        }
    }

    /**
     * Export patients list as CSV file.
     */
    public function exportCsv(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        $filter = $request->query('filter', 'active');
        if (! in_array($filter, ['active', 'archived', 'all'])) {
            $filter = 'active';
        }

        $appointmentStatus = $request->query('status');
        if (! in_array($appointmentStatus, ['completed', 'scheduled', 'cancelled', 'missed'])) {
            $appointmentStatus = null;
        }

        $searchTerm = $request->query('search');

        $doctorId = auth()->id();
        $patients = $this->patientRepository->getFilteredForDoctor($doctorId, $filter, $appointmentStatus, $searchTerm);

        $filename = 'patients_'.date('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($patients) {
            $file = fopen('php://output', 'w');

            // BOM for Excel Arabic support
            fwrite($file, "\xEF\xBB\xBF");

            // CSV Headers
            fputcsv($file, [
                'الاسم',
                'رقم الهاتف',
                'العمر',
                'الجنس',
                'فصيلة الدم',
                'الرقم القومي',
                'العنوان',
                'حالة خاصة',
                'سبب التنبيه',
                'الأمراض المزمنة',
                'الحساسية المسبقة',
                'آخر زيارة',
                'تاريخ التسجيل',
            ]);

            foreach ($patients as $patient) {
                $chronic = implode(', ', $patient->medicalInfo->chronic_diseases ?? []);
                $allergies = implode(', ', $patient->medicalInfo->allergies ?? []);

                fputcsv($file, [
                    $patient->name,
                    $patient->phone,
                    $patient->age,
                    $patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : $patient->gender),
                    $patient->blood_type,
                    $patient->national_id,
                    $patient->address,
                    $patient->is_flagged ? 'نعم' : 'لا',
                    $patient->flag_reason,
                    $chronic,
                    $allergies,
                    $patient->last_visit_date?->format('Y-m-d'),
                    $patient->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export patients list as elegant PDF printable report.
     */
    public function exportPdf(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        $filter = $request->query('filter', 'active');
        if (! in_array($filter, ['active', 'archived', 'all'])) {
            $filter = 'active';
        }

        $appointmentStatus = $request->query('status');
        if (! in_array($appointmentStatus, ['completed', 'scheduled', 'cancelled', 'missed'])) {
            $appointmentStatus = null;
        }

        $searchTerm = $request->query('search');

        $doctorId = auth()->id();
        $patients = $this->patientRepository->getFilteredForDoctor($doctorId, $filter, $appointmentStatus, $searchTerm);

        $doctor = auth()->user();

        return view('patients.export-pdf', compact('patients', 'filter', 'appointmentStatus', 'searchTerm', 'doctor'));
    }

    public function quickStore(Request $request)
    {
        Gate::authorize('create', Patient::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'age' => 'nullable|integer|min:0|max:150',
            'gender' => 'nullable|in:male,female',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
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

        $validated['doctor_id'] = auth()->id();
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
}
