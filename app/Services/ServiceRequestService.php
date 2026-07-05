<?php

namespace App\Services;

use App\DTOs\ServiceRequestDTO;
use App\Enums\ServiceRequestFileType;
use App\Enums\ServiceRequestStatus;
use App\Events\ServiceRequestAccepted;
use App\Events\ServiceRequestCancelled;
use App\Events\ServiceRequestCompleted;
use App\Events\ServiceRequestCreated;
use App\Events\ServiceRequestRejected;
use App\Events\ServiceRequestScheduled;
use App\Events\ServiceRequestSent;
use App\Events\ServiceRequestStarted;
use App\Models\MedicalProvider;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestStatusHistory;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ServiceRequestService
{
    public function __construct(
        private AuditLogService $auditLogService,
    ) {}

    public function createRequest(ServiceRequestDTO $dto): ServiceRequest
    {
        return DB::transaction(function () use ($dto) {
            $serviceRequest = ServiceRequest::create([
                'doctor_id' => $dto->doctor_id ?: auth()->id(),
                'branch_id' => $dto->branch_id,
                'patient_id' => $dto->patient_id,
                'appointment_id' => $dto->appointment_id,
                'provider_id' => $dto->provider_id,
                'catalog_item_id' => $dto->catalog_item_id,
                'type' => $dto->type,
                'category' => $dto->category,
                'title' => $dto->title,
                'clinical_indication' => $dto->clinical_indication,
                'diagnosis' => $dto->diagnosis,
                'notes' => $dto->notes,
                'urgency' => $dto->urgency,
                'status' => ServiceRequestStatus::Draft,
                'metadata' => $dto->metadata,
            ]);

            if (! empty($dto->files)) {
                $this->storeFiles($serviceRequest, $dto->files, 'doctor');
            }

            $this->recordStatusChange($serviceRequest, null, ServiceRequestStatus::Draft);
            $this->auditLogService->log($serviceRequest, 'created');

            event(new ServiceRequestCreated($serviceRequest));

            return $serviceRequest->load(['patient', 'provider', 'files']);
        });
    }

    public function updateDraft(ServiceRequest $serviceRequest, array $data): ServiceRequest
    {
        return DB::transaction(function () use ($serviceRequest, $data) {
            $oldValues = $serviceRequest->only(array_keys($data));

            $serviceRequest->update($data);

            $this->auditLogService->log($serviceRequest, 'updated', $oldValues, $data);

            return $serviceRequest->fresh(['patient', 'provider', 'files']);
        });
    }

    public function sendRequest(ServiceRequest $serviceRequest): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::Sent,
            ['expires_at' => now()->addHours(48)],
            function ($request) {
                $request->update(['status' => ServiceRequestStatus::PendingAcceptance]);
                $this->recordStatusChange($request, ServiceRequestStatus::Sent, ServiceRequestStatus::PendingAcceptance);
                event(new ServiceRequestSent($request));
            }
        );
    }

    public function acceptRequest(ServiceRequest $serviceRequest, MedicalProvider $provider): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::Accepted,
            [],
            function ($request) {
                event(new ServiceRequestAccepted($request));
            }
        );
    }

    public function rejectRequest(ServiceRequest $serviceRequest, MedicalProvider $provider, string $reason): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::Rejected,
            [
                'rejection_reason' => $reason,
                'rejected_at' => now(),
            ],
            function ($request) {
                event(new ServiceRequestRejected($request));
            }
        );
    }

    public function scheduleRequest(ServiceRequest $serviceRequest, Carbon $scheduledAt): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::Scheduled,
            ['scheduled_at' => $scheduledAt],
            function ($request) {
                event(new ServiceRequestScheduled($request));
            }
        );
    }

    public function collectSample(ServiceRequest $serviceRequest): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::SampleCollected,
            ['sample_collected_at' => now()],
        );
    }

    public function startProcessing(ServiceRequest $serviceRequest): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::InProgress,
            ['started_at' => now()],
            function ($request) {
                event(new ServiceRequestStarted($request));
            }
        );
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @param  array<int, string>  $fileTypes
     * @param  array<int, bool>  $isFinalReport
     */
    public function completeRequest(
        ServiceRequest $serviceRequest,
        ?string $providerReport,
        ?string $resultSummary,
        ?string $providerNotes,
        array $files = [],
        array $fileTypes = [],
        array $isFinalReport = [],
    ): ServiceRequest {
        return DB::transaction(function () use ($serviceRequest, $providerReport, $resultSummary, $providerNotes, $files, $fileTypes, $isFinalReport) {
            if (! empty($files)) {
                $this->storeProviderFiles($serviceRequest, $files, $fileTypes, $isFinalReport);
            }

            return $this->transitionStatus(
                $serviceRequest,
                ServiceRequestStatus::Completed,
                [
                    'provider_report' => $providerReport,
                    'result_summary' => $resultSummary,
                    'provider_notes' => $providerNotes,
                    'completed_at' => now(),
                ],
                function ($request) {
                    event(new ServiceRequestCompleted($request));
                }
            );
        });
    }

    public function cancelRequest(ServiceRequest $serviceRequest, string $reason): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::Cancelled,
            [
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ],
            function ($request) {
                event(new ServiceRequestCancelled($request));
            }
        );
    }

    public function expireRequest(ServiceRequest $serviceRequest): ServiceRequest
    {
        return $this->transitionStatus(
            $serviceRequest,
            ServiceRequestStatus::Expired,
        );
    }

    /**
     * @param  array<string, mixed>  $additionalData
     */
    private function transitionStatus(
        ServiceRequest $serviceRequest,
        ServiceRequestStatus $newStatus,
        array $additionalData = [],
        ?\Closure $afterTransition = null,
    ): ServiceRequest {
        $oldStatus = $serviceRequest->status;

        if (! $oldStatus->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "لا يمكن تغيير الحالة من '{$oldStatus->label()}' إلى '{$newStatus->label()}'."
            );
        }

        return DB::transaction(function () use ($serviceRequest, $oldStatus, $newStatus, $additionalData, $afterTransition) {
            $serviceRequest->update(array_merge(
                ['status' => $newStatus],
                $additionalData,
            ));

            $this->recordStatusChange($serviceRequest, $oldStatus, $newStatus);
            $this->auditLogService->log($serviceRequest, 'status_changed', ['status' => $oldStatus->value], ['status' => $newStatus->value]);

            if ($afterTransition) {
                $afterTransition($serviceRequest);
            }

            return $serviceRequest->fresh(['patient', 'provider', 'doctor', 'files']);
        });
    }

    private function recordStatusChange(
        ServiceRequest $serviceRequest,
        ?ServiceRequestStatus $fromStatus,
        ServiceRequestStatus $toStatus,
        ?string $reason = null,
    ): void {
        ServiceRequestStatusHistory::create([
            'service_request_id' => $serviceRequest->id,
            'from_status' => $fromStatus?->value,
            'to_status' => $toStatus->value,
            'changed_by_type' => $this->resolveActorType(),
            'changed_by_id' => $this->resolveActorId(),
            'reason' => $reason,
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function storeFiles(ServiceRequest $serviceRequest, array $files, string $uploaderType): void
    {
        $directory = "service-requests/{$serviceRequest->doctor_id}/{$serviceRequest->id}";

        foreach ($files as $file) {
            $path = $file->store($directory, 'local');

            $serviceRequest->files()->create([
                'uploaded_by_type' => $uploaderType,
                'uploaded_by_id' => $this->resolveActorId(),
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'file_type' => ServiceRequestFileType::Attachment->value,
            ]);
        }
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @param  array<int, string>  $fileTypes
     * @param  array<int, bool>  $isFinalReport
     */
    public function storeProviderFiles(
        ServiceRequest $serviceRequest,
        array $files,
        array $fileTypes = [],
        array $isFinalReport = [],
    ): void {
        $directory = "service-requests/provider/{$serviceRequest->provider_id}/{$serviceRequest->id}";

        foreach ($files as $index => $file) {
            $path = $file->store($directory, 'local');

            $serviceRequest->files()->create([
                'uploaded_by_type' => 'provider',
                'uploaded_by_id' => $this->resolveActorId(),
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'file_type' => $fileTypes[$index] ?? ServiceRequestFileType::Attachment->value,
                'is_final_report' => $isFinalReport[$index] ?? false,
            ]);
        }
    }

    private function resolveActorType(): string
    {
        if (auth()->guard('web')->check()) {
            return 'doctor';
        }
        if (auth()->guard('provider')->check()) {
            return 'provider';
        }
        if (auth()->guard('admin')->check()) {
            return 'admin';
        }

        return 'system';
    }

    private function resolveActorId(): ?int
    {
        foreach (['web', 'provider', 'admin'] as $guard) {
            if (auth()->guard($guard)->check()) {
                return auth()->guard($guard)->id();
            }
        }

        return null;
    }
}
