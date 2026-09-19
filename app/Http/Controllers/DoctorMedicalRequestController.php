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
            ->where('doctor_id', current_actor_doctor_id());

        if ($statusFilter === 'archived') {
            $query->onlyTrashed();
        } elseif ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        $query->latest();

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

        $medicalRequests = $query->paginate(15);

        if ($request->ajax()) {
            return view('medical-requests.partials.table', compact('medicalRequests'))->render();
        }

        return view('medical-requests.global_index', compact('medicalRequests', 'searchTerm', 'statusFilter', 'typeFilter'));
    }

    /**
     * Display medical requests of a specific patient.
     */
    public function index(Patient $patient, Request $request)
    {
        Gate::authorize('view', $patient);

        $statusFilter = $request->query('status');
        $query = $patient->medicalRequests()
            ->with(['serviceProvider', 'serviceProvider.providerType']);

        if ($statusFilter === 'archived') {
            $query->onlyTrashed();
        }

        $medicalRequests = $query->latest()->paginate(15);

        return view('medical-requests.index', compact('patient', 'medicalRequests', 'statusFilter'));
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

        $patients = $patient ? collect([$patient]) : Patient::where('doctor_id', current_actor_doctor_id())->latest()->get();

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

        $data['doctor_id'] = current_actor_doctor_id();
        $data['branch_id'] = current_branch_id();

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
            is_staff() ? 'staff' : 'doctor',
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

    /**
     * Upload PDF report/attachments directly to a medical request (Doctor/Staff).
     */
    public function uploadAttachment(Request $request, MedicalRequest $medicalRequest)
    {
        Gate::authorize('view', $medicalRequest);

        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => ['file', 'mimes:pdf,jpg,jpeg,png,gif,webp', 'max:15360'],
            'result_summary' => ['nullable', 'string', 'max:5000'],
            'center_notes' => ['nullable', 'string', 'max:2000'],
            'mark_completed' => ['nullable', 'boolean'],
        ], [
            'files.required' => 'يرجى اختيار ملف تقرير التحاليل بصيغة PDF أو صورة.',
            'files.*.mimes' => 'أنواع الملفات المسموحة: PDF, JPG, PNG, GIF, WebP.',
            'files.*.max' => 'الحد الأقصى لحجم الملف 15 ميجابايت.',
        ]);

        $files = $request->file('files', []);
        $data = [
            'result_summary' => $request->input('result_summary') ?? $medicalRequest->result_summary,
            'center_notes' => $request->input('center_notes') ?? $medicalRequest->center_notes,
            'is_abnormal' => false,
        ];

        // If mark_completed is set or request was not completed yet, update status
        if ($request->boolean('mark_completed') || $medicalRequest->status->value !== 'completed') {
            $this->requestService->completeRequest($medicalRequest, $data, ['result' => $files]);
        } else {
            // Just attach files and update result_summary
            $medicalRequest->update([
                'result_summary' => $data['result_summary'],
                'center_notes' => $data['center_notes'],
            ]);
            $directory = "medical-requests/{$medicalRequest->doctor_id}/{$medicalRequest->service_provider_id}";
            foreach ($files as $file) {
                $path = $file->store($directory, 'local');
                $attachment = $medicalRequest->attachments()->create([
                    'uploaded_by_type' => is_staff() ? 'staff' : 'doctor',
                    'uploaded_by_id' => auth()->id(),
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'category' => 'result',
                ]);

                // Sync to linked Radiology record if exists
                if ($medicalRequest->radiology) {
                    $medicalRequest->radiology->files()->firstOrCreate(
                        ['file_path' => $path],
                        [
                            'original_name' => $attachment->original_name,
                            'mime_type' => $attachment->mime_type,
                            'file_size' => $attachment->file_size,
                        ]
                    );
                }
            }
        }

        return back()->with('success', 'تم رفع تقرير التحاليل والنتائج بنجاح إلى ملف الطلب.');
    }

    /**
     * Archive (soft-delete) a medical request.
     */
    public function destroy(MedicalRequest $request)
    {
        if ($request->status->value !== 'cancelled') {
            return back()->with('error', 'لا يمكن نقل طلب الفحص إلى الأرشيف إلا إذا كانت حالته «ملغي».');
        }

        Gate::authorize('delete', $request);

        $title = $request->title;
        $request->delete();

        return back()->with('success', "تم نقل طلب الفحص «{$title}» إلى الأرشيف بنجاح.");
    }

    /**
     * Restore an archived medical request.
     */
    public function restore(MedicalRequest $request)
    {
        Gate::authorize('restore', $request);

        $title = $request->title;
        $request->restore();

        return back()->with('success', "تم استعادة طلب الفحص «{$title}» من الأرشيف بنجاح.");
    }

    /**
     * Permanently delete a medical request and its files.
     */
    public function forceDelete(MedicalRequest $request)
    {
        if ($request->status->value !== 'cancelled') {
            return back()->with('error', 'لا يمكن حذف طلب الفحص نهائياً إلا إذا كانت حالته «ملغي».');
        }

        Gate::authorize('forceDelete', $request);

        $title = $request->title;

        // Delete attachment files from local disk
        foreach ($request->attachments as $attachment) {
            if ($attachment->existsOnDisk()) {
                Storage::disk('local')->delete($attachment->file_path);
            }
        }

        $request->forceDelete();

        return back()->with('success', "تم حذف طلب الفحص «{$title}» نهائياً وبشكل كامل من النظام.");
    }
}
