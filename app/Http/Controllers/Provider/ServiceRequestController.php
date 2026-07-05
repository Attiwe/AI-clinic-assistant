<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\CompleteServiceRequestRequest;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use App\Repositories\ServiceRequestRepository;
use App\Services\ServiceRequestService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceRequestController extends Controller
{
    public function __construct(
        private ServiceRequestService $serviceRequestService,
        private ServiceRequestRepository $repository,
    ) {}

    public function index(Request $request): View
    {
        $provider = Auth::guard('provider')->user();
        $serviceRequests = $this->repository->getForProvider($provider->id, $request->all());
        $stats = $this->repository->getStatsForProvider($provider->id);

        return view('provider.requests.index', compact('serviceRequests', 'stats', 'provider'));
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $serviceRequest->load(['patient', 'doctor', 'catalogItem', 'files', 'statusHistory']);

        return view('provider.requests.show', compact('serviceRequest', 'provider'));
    }

    public function accept(ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $this->serviceRequestService->acceptRequest($serviceRequest, $provider);

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم قبول الطلب بنجاح.');
    }

    public function reject(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'يجب إدخال سبب الرفض.',
        ]);

        $this->serviceRequestService->rejectRequest($serviceRequest, $provider, $request->rejection_reason);

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم رفض الطلب.');
    }

    public function schedule(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
        ], [
            'scheduled_at.required' => 'يجب تحديد الموعد.',
            'scheduled_at.after' => 'يجب أن يكون الموعد في المستقبل.',
        ]);

        $this->serviceRequestService->scheduleRequest($serviceRequest, Carbon::parse($request->scheduled_at));

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم تحديد الموعد بنجاح.');
    }

    public function collectSample(ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $this->serviceRequestService->collectSample($serviceRequest);

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم تسجيل سحب العينة بنجاح.');
    }

    public function startProcessing(ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $this->serviceRequestService->startProcessing($serviceRequest);

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم بدء تنفيذ الطلب.');
    }

    public function complete(CompleteServiceRequestRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $this->serviceRequestService->completeRequest(
            serviceRequest: $serviceRequest,
            providerReport: $request->provider_report,
            resultSummary: $request->result_summary,
            providerNotes: $request->provider_notes,
            files: $request->file('files', []),
            fileTypes: $request->input('file_types', []),
            isFinalReport: $request->input('is_final_report', []),
        );

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم إكمال الطلب ورفع النتائج بنجاح.');
    }

    public function uploadFiles(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $request->validate([
            'files' => ['required', 'array', 'max:10'],
            'files.*' => ['file', 'max:51200'],
        ]);

        $this->serviceRequestService->storeProviderFiles(
            $serviceRequest,
            $request->file('files'),
            $request->input('file_types', []),
            $request->input('is_final_report', []),
        );

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم رفع الملفات بنجاح.');
    }

    public function downloadFile(ServiceRequest $serviceRequest, ServiceRequestFile $file): StreamedResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        return Storage::disk('local')->download($file->file_path, $file->original_name);
    }

    public function cancel(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureOwnership($serviceRequest, $provider->id);

        $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:500'],
        ]);

        $this->serviceRequestService->cancelRequest($serviceRequest, $request->cancellation_reason);

        return redirect()->route('provider.requests.show', $serviceRequest)
            ->with('success', 'تم إلغاء الطلب.');
    }

    private function ensureOwnership(ServiceRequest $serviceRequest, int $providerId): void
    {
        $actual = ServiceRequest::withoutGlobalScopes()->where('id', $serviceRequest->id)->value('provider_id');
        if ((int) $actual !== $providerId) {
            abort(403, 'ليس لديك صلاحية للوصول إلى هذا الطلب.');
        }
    }
}
