<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

readonly class RadiologyDTO
{
    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function __construct(
        public int $patient_id,
        public int $doctor_id,
        public string $type,
        public string $title,
        public string $radiology_date,
        public ?int $branch_id = null,
        public ?int $appointment_id = null,
        public ?string $body_part = null,
        public ?string $result = null,
        public ?string $notes = null,
        public string $status = 'pending',
        public ?string $doctor_note = null,
        public array $files = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            patient_id: $data['patient_id'],
            doctor_id: $data['doctor_id'] ?? current_actor_doctor_id(),
            type: $data['type'],
            title: $data['title'],
            radiology_date: $data['radiology_date'],
            branch_id: $data['branch_id'] ?? null,
            appointment_id: $data['appointment_id'] ?? null,
            body_part: $data['body_part'] ?? null,
            result: $data['result'] ?? null,
            notes: $data['notes'] ?? null,
            status: $data['status'] ?? 'pending',
            doctor_note: $data['doctor_note'] ?? null,
            files: $data['files'] ?? [],
        );
    }
}
