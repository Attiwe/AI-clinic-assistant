<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

readonly class ServiceRequestDTO
{
    /**
     * @param  array<int, UploadedFile>  $files
     * @param  array<string, mixed>|null  $metadata
     */
    public function __construct(
        public int $patient_id,
        public int $provider_id,
        public string $type,
        public string $title,
        public int $doctor_id = 0,
        public ?int $branch_id = null,
        public ?int $appointment_id = null,
        public ?int $catalog_item_id = null,
        public ?string $category = null,
        public ?string $clinical_indication = null,
        public ?string $diagnosis = null,
        public ?string $notes = null,
        public string $urgency = 'routine',
        public ?array $metadata = null,
        public array $files = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            patient_id: $data['patient_id'],
            provider_id: $data['provider_id'],
            type: $data['type'],
            title: $data['title'],
            doctor_id: $data['doctor_id'] ?? auth()->id(),
            branch_id: $data['branch_id'] ?? null,
            appointment_id: $data['appointment_id'] ?? null,
            catalog_item_id: $data['catalog_item_id'] ?? null,
            category: $data['category'] ?? null,
            clinical_indication: $data['clinical_indication'] ?? null,
            diagnosis: $data['diagnosis'] ?? null,
            notes: $data['notes'] ?? null,
            urgency: $data['urgency'] ?? 'routine',
            metadata: $data['metadata'] ?? null,
            files: $data['files'] ?? [],
        );
    }
}
