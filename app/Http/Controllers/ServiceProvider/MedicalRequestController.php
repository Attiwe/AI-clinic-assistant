<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Events\MedicalRequestStatusChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteMedicalRequestRequest;
use App\Http\Requests\UpdateCompletedMedicalRequestRequest;
use App\Http\Requests\UpdateMedicalRequestStatusRequest;
use App\Models\MedicalRequest;
use App\Models\MedicalRequestAttachment;
use App\Services\MedicalRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MedicalRequestController extends Controller
{
    public function __construct(
        protected MedicalRequestService $requestService
    ) {}

    /**
     * Display a listing of incoming requests.
     */
    public function index(Request $request)
    {
        $provider = Auth::guard('service_provider')->user();
        $statusFilter = $request->query('status');
        $searchTerm = $request->query('search');

        $query = MedicalRequest::with(['patient', 'doctor'])
            ->forServiceProvider($provider->id)
            ->latest();

        if ($statusFilter) {
            $query->byStatus($statusFilter);
        }

        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('body_part', 'like', "%{$searchTerm}%")
                    ->orWhereHas('patient', function ($pq) use ($searchTerm) {
                        $pq->where('name', 'like', "%{$searchTerm}%");
                    })
                    ->orWhereHas('doctor', function ($dq) use ($searchTerm) {
                        $dq->where('name', 'like', "%{$searchTerm}%");
                    });
            });
        }

        $medicalRequests = $query->paginate(15);

        return view('service-provider.requests.index', compact('medicalRequests', 'statusFilter', 'searchTerm'));
    }

    /**
     * Display request details.
     */
    public function show(MedicalRequest $request)
    {
        $provider = Auth::guard('service_provider')->user();
        if ($request->service_provider_id !== $provider->id) {
            abort(403);
        }

        $request->load(['patient', 'doctor', 'statusHistory', 'attachments']);

        return view('service-provider.requests.show', compact('request'));
    }

    /**
     * Update request status.
     */
    public function updateStatus(UpdateMedicalRequestStatusRequest $requestRequest, MedicalRequest $request)
    {
        $provider = Auth::guard('service_provider')->user();
        if ($request->service_provider_id !== $provider->id) {
            abort(403);
        }

        $validated = $requestRequest->validated();
        $notes = $validated['notes'] ?? null;

        $this->requestService->updateStatus(
            $request,
            $validated['status'],
            'service_provider',
            $provider->id,
            $notes
        );

        // Broadcast status update
        event(new MedicalRequestStatusChanged($request, $notes));

        return redirect()
            ->route('service-provider.requests.show', $request)
            ->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    /**
     * Complete the request and upload results.
     */
    public function complete(CompleteMedicalRequestRequest $requestRequest, MedicalRequest $request)
    {
        $provider = Auth::guard('service_provider')->user();
        if ($request->service_provider_id !== $provider->id) {
            abort(403);
        }

        $validated = $requestRequest->validated();
        $files = $requestRequest->file('files');

        $data = [
            'result_summary' => $validated['result_summary'] ?? null,
            'center_notes' => $validated['center_notes'] ?? null,
            'is_abnormal' => $requestRequest->boolean('is_abnormal'),
        ];

        // Group files under 'result' category
        $groupedFiles = [
            'result' => $files,
        ];

        $this->requestService->completeRequest($request, $data, $groupedFiles);

        // Broadcast status update (completed)
        event(new MedicalRequestStatusChanged($request, 'تم إنهاء الفحص ورفع التقارير الطبية.'));

        return redirect()
            ->route('service-provider.requests.show', $request)
            ->with('success', 'تم إنهاء الفحص ورفع النتائج بنجاح إلى ملف المريض.');
    }

    /**
     * Update completed request results and optionally add more files.
     */
    public function updateResults(UpdateCompletedMedicalRequestRequest $requestRequest, MedicalRequest $request)
    {
        $provider = Auth::guard('service_provider')->user();
        if ($request->service_provider_id !== $provider->id) {
            abort(403);
        }

        if ($request->status->value !== 'completed') {
            return back()->with('error', 'يمكن تعديل النتائج للطلبات المكتملة فقط.');
        }

        $validated = $requestRequest->validated();
        $files = $requestRequest->file('files', []);

        $data = [
            'result_summary' => $validated['result_summary'] ?? null,
            'center_notes' => $validated['center_notes'] ?? null,
            'is_abnormal' => $requestRequest->boolean('is_abnormal'),
        ];

        $groupedFiles = ! empty($files) ? ['result' => $files] : [];

        $this->requestService->updateCompletedResults($request, $data, $groupedFiles);

        event(new MedicalRequestStatusChanged($request, 'تم تحديث نتائج وتقارير الفحص الطبي بواسطة المركز.'));

        return redirect()
            ->route('service-provider.requests.show', $request)
            ->with('success', 'تم تحديث نتائج وتقارير الفحص بنجاح.');
    }

    /**
     * Delete an attachment from a completed request.
     */
    public function destroyAttachment(MedicalRequest $request, MedicalRequestAttachment $attachment)
    {
        $provider = Auth::guard('service_provider')->user();
        if ($request->service_provider_id !== $provider->id || $attachment->medical_request_id !== $request->id) {
            abort(403);
        }

        if ($request->status->value !== 'completed') {
            return back()->with('error', 'يمكن حذف المرفقات للطلبات المكتملة فقط.');
        }

        $this->requestService->deleteAttachment($request, $attachment);

        return redirect()
            ->route('service-provider.requests.show', $request)
            ->with('success', 'تم حذف المرفق بنجاح.');
    }

    /**
     * Download attachment.
     */
    public function download(MedicalRequest $request, MedicalRequestAttachment $attachment)
    {
        $provider = Auth::guard('service_provider')->user();
        if ($request->service_provider_id !== $provider->id || $attachment->medical_request_id !== $request->id) {
            abort(403);
        }

        if (! $attachment->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود على الخادم.');
        }

        return Storage::disk('local')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    /**
     * Synchronize statistics (JSON for live updates).
     */
    public function sync()
    {
        $provider = Auth::guard('service_provider')->user();
        if (! $provider) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $unreadNotifications = $provider->unreadNotificationsCount();
        $pendingRequests = MedicalRequest::forServiceProvider($provider->id)->byStatus('pending')->count();

        return response()->json([
            'unread_notifications' => $unreadNotifications,
            'pending_requests' => $pendingRequests,
        ]);
    }
}
