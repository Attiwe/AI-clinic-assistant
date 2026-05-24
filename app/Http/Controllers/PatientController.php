<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\PatientDTO;
use App\Http\Requests\StorePatientRequest;
use App\Jobs\GenerateAISummaryJob;
use App\Models\Patient;
use App\Services\PatientService;
use App\Services\WhatsApp\WhatsAppService;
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
        $doctorId = auth()->id();

        if ($searchTerm) {
            $patients = $this->patientRepository->searchForDoctor($doctorId, $searchTerm);
        } else {
            $patients = $this->patientRepository->paginateForDoctor($doctorId);
        }

        return view('patients.index', compact('patients', 'searchTerm'));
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

    public function destroy(Patient $patient)
    {
        Gate::authorize('delete', $patient);

        $this->patientRepository->delete($patient);

        return redirect()->route('patients.index')->with('success', 'تم حذف المريض بنجاح.');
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

        $instance = $doctor->whatsapp_phone_number_id ?: config('services.evolution.instance');
        $apiKey = $doctor->whatsapp_access_token ?: config('services.evolution.api_key');

        if (! $instance || ! $apiKey) {
            return back()->with('error', 'يرجى ضبط إعدادات WhatsApp في صفحة الإعدادات أو ملف التكوين أولاً.');
        }

        try {
            $whatsAppService = WhatsAppService::forDoctor($instance, $apiKey);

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
    public function exportCsv()
    {
        Gate::authorize('viewAny', Patient::class);

        $doctor = auth()->user();
        $patients = $doctor->patients()
            ->with(['conditions', 'medicalInfo'])
            ->orderBy('name')
            ->get();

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
                'آخر زيارة',
                'تاريخ التسجيل',
            ]);

            foreach ($patients as $patient) {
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
                    $patient->last_visit_date?->format('Y-m-d'),
                    $patient->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
