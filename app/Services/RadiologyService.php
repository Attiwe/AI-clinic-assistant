<?php

namespace App\Services;

use App\DTOs\RadiologyDTO;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RadiologyService
{
    public function createRadiology(RadiologyDTO $dto): Radiology
    {
        return DB::transaction(function () use ($dto) {
            $radiology = Radiology::create([
                'patient_id' => $dto->patient_id,
                'doctor_id' => $dto->doctor_id,
                'branch_id' => $dto->branch_id,
                'appointment_id' => $dto->appointment_id,
                'type' => $dto->type,
                'title' => $dto->title,
                'body_part' => $dto->body_part,
                'radiology_date' => $dto->radiology_date,
                'result' => $dto->result,
                'notes' => $dto->notes,
                'status' => $dto->status,
                'doctor_note' => $dto->doctor_note,
            ]);

            if (! empty($dto->files)) {
                $this->storeFiles($radiology, $dto->files);
            }

            return $radiology->load('files');
        });
    }

    public function updateRadiology(Radiology $radiology, RadiologyDTO $dto): Radiology
    {
        return DB::transaction(function () use ($radiology, $dto) {
            $radiology->update([
                'type' => $dto->type,
                'title' => $dto->title,
                'body_part' => $dto->body_part,
                'radiology_date' => $dto->radiology_date,
                'appointment_id' => $dto->appointment_id,
                'result' => $dto->result,
                'notes' => $dto->notes,
                'status' => $dto->status,
                'doctor_note' => $dto->doctor_note,
            ]);

            if (! empty($dto->files)) {
                $this->storeFiles($radiology, $dto->files);
            }

            return $radiology->fresh('files');
        });
    }

    public function deleteRadiology(Radiology $radiology): void
    {
        DB::transaction(function () use ($radiology) {
            // Delete all associated files from disk
            foreach ($radiology->files as $file) {
                Storage::disk('local')->delete($file->file_path);
            }

            $radiology->delete();
        });
    }

    public function deleteFile(RadiologyFile $file): void
    {
        Storage::disk('local')->delete($file->file_path);
        $file->delete();
    }

    /**
     * Store uploaded files for a radiology record.
     *
     * @param  array<int, UploadedFile>  $files
     */
    private function storeFiles(Radiology $radiology, array $files): void
    {
        $directory = "radiology/{$radiology->doctor_id}/{$radiology->patient_id}";

        foreach ($files as $file) {
            $path = $file->store($directory, 'local');

            $radiology->files()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }
}
