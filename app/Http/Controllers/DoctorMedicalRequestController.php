<?php

namespace App\Http\Controllers;

use App\DTOs\MedicalRequestDTO;
use App\Events\MedicalRequestCreated;
use App\Events\MedicalRequestStatusChanged;
use App\Http\Requests\StoreMedicalRequestRequest;
use App\Models\MedicalRequest;
use App\Models\MedicalRequestAttachment;
use App\Models\Patient;
use App\Models\ServiceProvider;
use App\Services\MedicalRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DoctorMedicalRequestController extends Controller
{
    public function __construct(
        protected MedicalRequestService $requestService
    ) {}

    /**
     * Display a global listing of sent medical requests.
     */
    public function globalIndex(Request $request)
    {
        $searchTerm = $request->query('search');
        $statusFilter = $request->query('status');
        $typeFilter = $request->query('type');

        $query = MedicalRequest::with(['patient', 'serviceProvider', 'serviceProvider.providerType'])
            ->where('doctor_id', auth()->id())
            ->latest();

        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('body_part', 'like', "%{$searchTerm}%")
                    ->orWhereHas('patient', function ($pq) use ($searchTerm) {
                        $pq->where('name', 'like', "%{$searchTerm}%");
                    })
                    ->orWhereHas('serviceProvider', function ($spq) use ($searchTerm) {
                        $spq->where('name', 'like', "%{$searchTerm}%");
                    });
            });
        }

        if ($typeFilter) {
            $query->where('request_type', $typeFilter);
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        $medicalRequests = $query->paginate(15);

        if ($request->ajax()) {
            return view('medical-requests.partials.table', compact('medicalRequests'))->render();
        }

        return view('medical-requests.global_index', compact('medicalRequests', 'searchTerm', 'statusFilter', 'typeFilter'));
    }

    /**
     * Display medical requests of a specific patient.
     */
    public function index(Patient $patient)
    {
        Gate::authorize('view', $patient);

        $medicalRequests = $patient->medicalRequests()
            ->with(['serviceProvider', 'serviceProvider.providerType'])
            ->latest()
            ->paginate(15);

        return view('medical-requests.index', compact('patient', 'medicalRequests'));
    }

    /**
     * Show request creation form.
     */
    public function create(?Patient $patient = null)
    {
        if ($patient) {
            Gate::authorize('update', $patient);
        }

        $serviceProviders = ServiceProvider::with('providerType')->active()->get();

        $appointments = $patient ? $patient->appointments()
            ->latest('appointment_date')
            ->take(15)
            ->get() : collect();

        $patients = $patient ? collect([$patient]) : Patient::where('doctor_id', auth()->id())->latest()->get();

        return view('medical-requests.create', compact('patient', 'serviceProviders', 'appointments', 'patients'));
    }

    /**
     * Store new medical request.
     */
    public function store(StoreMedicalRequestRequest $request, ?Patient $patient = null)
    {
        $data = $request->validated();

        if ($patient) {
            Gate::authorize('update', $patient);
            $data['patient_id'] = $patient->id;
        } else {
            $patientId = $data['patient_id'];
            $patientObj = Patient::findOrFail($patientId);
            Gate::authorize('update', $patientObj);
            $data['patient_id'] = $patientId;
        }

        $data['doctor_id'] = auth()->id();
        $data['branch_id'] = session('active_branch_id');

        // Extract provider_type_id from ServiceProvider
        $sp = ServiceProvider::findOrFail($data['service_provider_id']);
        $data['provider_type_id'] = $sp->provider_type_id;

        $dto = MedicalRequestDTO::fromArray($data);
        $medicalRequest = $this->requestService->createRequest($dto);

        // Fire Event for real-time dashboard updates & notifications
        event(new MedicalRequestCreated($medicalRequest));

        if ($patient) {
            return redirect()
                ->route('medical-requests.index', $patient)
                ->with('success', 'تم إرسال طلب الفحص للمركز بنجاح وجاري المتابعة.');
        }

        return redirect()
            ->route('medical-requests.global-index')
            ->with('success', 'تم إرسال طلب الفحص للمركز بنجاح وجاري المتابعة.');
    }

    /**
     * Display request details, status history, and uploaded files.
     */
    public function show(MedicalRequest $request)
    {
        Gate::authorize('view', $request);

        $request->load(['patient', 'serviceProvider', 'serviceProvider.providerType', 'statusHistory', 'attachments']);

        return view('medical-requests.show', compact('request'));
    }

    /**
     * Cancel a pending/received request.
     */
    public function cancel(MedicalRequest $request)
    {
        Gate::authorize('cancel', $request);

        $this->requestService->updateStatus(
            $request,
            'cancelled',
            'doctor',
            auth()->id(),
            'تم إلغاء الطلب من قبل الطبيب.'
        );

        // Broadcast status update
        event(new MedicalRequestStatusChanged($request, 'تم إلغاء الطلب من قبل الطبيب.'));

        return back()->with('success', 'تم إلغاء طلب الفحص بنجاح.');
    }

    /**
     * Download request results.
     */
    public function download(MedicalRequestAttachment $attachment)
    {
        $request = $attachment->medicalRequest;
        Gate::authorize('view', $request);

        if (! $attachment->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود على الخادم.');
        }

        return Storage::disk('local')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    /**
     * View request results inline in browser.
     */
    public function viewAttachment(MedicalRequestAttachment $attachment)
    {
        $request = $attachment->medicalRequest;
        Gate::authorize('view', $request);

        if (! $attachment->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود على الخادم.');
        }

        return Storage::disk('local')->response(
            $attachment->file_path,
            $attachment->original_name,
            [
                'Content-Disposition' => 'inline; filename="'.$attachment->original_name.'"',
            ]
        );
    }
}
