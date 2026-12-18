<?php

namespace App\Services;

use App\DTOs\MedicalRequestDTO;
use App\Models\MedicalRequest;
use App\Models\MedicalRequestAttachment;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MedicalRequestService
{
    /**
     * Create a new medical request and automatically create linked Radiology record.
     */
    public function createRequest(MedicalRequestDTO $dto): MedicalRequest
    {
        return DB::transaction(function () use ($dto) {
            // 1. Create linked Radiology record
            // Map request_type ('radiology', 'lab_test') to RadiologyType enum values
            $radiologyType = $dto->request_type === 'radiology'
                ? ($dto->details['radiology_modality'] ?? 'xray')
                : 'lab_test';

            $radiology = Radiology::create([
                'patient_id' => $dto->patient_id,
                'doctor_id' => $dto->doctor_id,
                'branch_id' => $dto->branch_id,
                'appointment_id' => $dto->appointment_id,
                'type' => $radiologyType,
                'title' => $dto->title,
                'body_part' => $dto->body_part,
                'radiology_date' => now()->toDateString(),
                'status' => 'pending', // Pending result
                'doctor_note' => $dto->description,
                'service_provider_id' => $dto->service_provider_id,
            ]);

            // 2. Create the MedicalRequest record
            $requestData = $dto->toArray();
            $requestData['radiology_id'] = $radiology->id;

            $medicalRequest = MedicalRequest::create($requestData);

            // 3. Link Radiology back to MedicalRequest
            $radiology->update(['medical_request_id' => $medicalRequest->id]);

            // 4. Record initial status history
            $medicalRequest->statusHistory()->create([
                'from_status' => null,
                'to_status' => 'pending',
                'changed_by_type' => 'doctor',
                'changed_by_id' => $dto->doctor_id,
                'notes' => 'تم إنشاء طلب الفحص وإرساله بنجاح.',
            ]);

            return $medicalRequest;
        });
    }

    /**
     * Update request status and write history.
     */
    public function updateStatus(MedicalRequest $request, string $newStatus, string $actorType, int $actorId, ?string $notes = null): MedicalRequest
    {
        return DB::transaction(function () use ($request, $newStatus, $actorType, $actorId, $notes) {
            $oldStatus = $request->status;

            $request->update([
                'status' => $newStatus,
            ]);

            $request->statusHistory()->create([
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'changed_by_type' => $actorType,
                'changed_by_id' => $actorId,
                'notes' => $notes,
            ]);

            // If cancelled/rejected, update the linked Radiology record status as well
            if (in_array($newStatus, ['cancelled', 'rejected'])) {
                $request->radiology?->update([
                    'status' => 'normal', // Free up or close
                    'notes' => 'تم إلغاء أو رفض الطلب: '.($notes ?? ''),
                ]);
            }

            return $request->fresh();
        });
    }

    /**
     * Complete request from service provider dashboard, saving files and notes.
     *
     * @param  array<int, UploadedFile>  $files
     */
    public function completeRequest(MedicalRequest $request, array $data, array $files): MedicalRequest
    {
        return DB::transaction(function () use ($request, $data, $files) {
            $oldStatus = $request->status;

            // 1. Update MedicalRequest info
            $request->update([
                'status' => 'completed',
                'result_summary' => $data['result_summary'] ?? null,
                'center_notes' => $data['center_notes'] ?? null,
                'completed_at' => now(),
            ]);

            // 2. Record status history
            $request->statusHistory()->create([
                'from_status' => $oldStatus,
                'to_status' => 'completed',
                'changed_by_type' => 'service_provider',
                'changed_by_id' => $request->service_provider_id,
                'notes' => 'تم إنهاء طلب الفحص ورفع النتائج بنجاح.',
            ]);

            // 3. Store uploaded files
            $this->storeAttachments($request, $files);

            // 4. Sync results with linked Radiology record
            $this->syncRadiologyResults($request, $data);

            return $request->fresh(['attachments', 'radiology']);
        });
    }

    /**
     * Update completed request results and optionally add new files from service provider dashboard.
     *
     * @param  array<string, array<int, UploadedFile>>  $files
     */
    public function updateCompletedResults(MedicalRequest $request, array $data, array $files = []): MedicalRequest
    {
        return DB::transaction(function () use ($request, $data, $files) {
            $request->update([
                'result_summary' => $data['result_summary'] ?? null,
                'center_notes' => $data['center_notes'] ?? null,
            ]);

            $request->statusHistory()->create([
                'from_status' => $request->status,
                'to_status' => $request->status,
                'changed_by_type' => 'service_provider',
                'changed_by_id' => $request->service_provider_id,
                'notes' => 'تم تعديل نتائج وتقارير الفحص بواسطة المركز.',
            ]);

            if (! empty($files)) {
                $this->storeAttachments($request, $files);
            }

            $this->syncRadiologyResults($request, $data);

            return $request->fresh(['attachments', 'radiology']);
        });
    }

    /**
     * Delete a request attachment and its synced RadiologyFile record.
     */
    public function deleteAttachment(MedicalRequest $request, MedicalRequestAttachment $attachment): void
    {
        DB::transaction(function () use ($request, $attachment) {
            if ($request->radiology) {
                $request->radiology->files()->where('file_path', $attachment->file_path)->delete();
            }

            if (Storage::disk('local')->exists($attachment->file_path)) {
                Storage::disk('local')->delete($attachment->file_path);
            }

            $attachment->delete();
        });
    }

    /**
     * Sync medical request results and attachments to the linked Radiology record.
     */
    private function syncRadiologyResults(MedicalRequest $request, array $data): void
    {
        if (! $request->radiology) {
            return;
        }

        $radiology = $request->radiology;
        $radiology->update([
            'result' => $data['result_summary'] ?? null,
            'notes' => ($radiology->notes ? $radiology->notes."\n" : '').'ملاحظات المركز: '.($data['center_notes'] ?? ''),
            'status' => ($data['is_abnormal'] ?? false) ? 'abnormal' : 'normal',
        ]);

        foreach ($request->fresh(['attachments'])->attachments as $attachment) {
            $radiology->files()->firstOrCreate(
                ['file_path' => $attachment->file_path],
                [
                    'original_name' => $attachment->original_name,
                    'mime_type' => $attachment->mime_type,
                    'file_size' => $attachment->file_size,
                ]
            );
        }
    }

    /**
     * Store request attachments.
     */
    private function storeAttachments(MedicalRequest $request, array $files): void
    {
        $directory = "medical-requests/{$request->doctor_id}/{$request->service_provider_id}";

        foreach ($files as $category => $fileList) {
            if (! is_array($fileList)) {
                $fileList = [$fileList];
            }

            foreach ($fileList as $file) {
                if ($file instanceof UploadedFile) {
                    $path = $file->store($directory, 'local');

                    $request->attachments()->create([
                        'uploaded_by_type' => 'service_provider',
                        'uploaded_by_id' => $request->service_provider_id,
                        'file_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'category' => $category, // 'result', 'report', etc.
                    ]);
                }
            }
        }
    }
}
