<?php

namespace App\DTOs;

readonly class MedicalRequestDTO
{
    public function __construct(
        public int $patient_id,
        public int $doctor_id,
        public int $service_provider_id,
        public int $provider_type_id,
        public string $request_type, // 'radiology', 'lab_test'
        public string $title,
        public ?int $branch_id = null,
        public ?int $appointment_id = null,
        public ?string $description = null,
        public ?string $body_part = null,
        public ?string $clinical_info = null,
        public string $priority = 'normal', // 'normal', 'urgent', 'emergency'
        public ?string $doctor_notes = null,
        public ?array $details = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $details = $data['details'] ?? null;

        if ($details === null) {
            $typeSpecific = array_filter([
                'radiology_modality' => $data['radiology_modality'] ?? null,
                'contrast_required' => $data['contrast_required'] ?? null,
                'sample_type' => $data['sample_type'] ?? null,
                'fasting_required' => $data['fasting_required'] ?? null,
            ], static fn ($value) => $value !== null && $value !== '');

            $details = $typeSpecific !== [] ? $typeSpecific : null;
        }

        return new self(
            patient_id: $data['patient_id'],
            doctor_id: $data['doctor_id'] ?? current_actor_doctor_id(),
            service_provider_id: $data['service_provider_id'],
            provider_type_id: $data['provider_type_id'],
            request_type: $data['request_type'],
            title: $data['title'],
            branch_id: $data['branch_id'] ?? current_branch_id(),
            appointment_id: $data['appointment_id'] ?? null,
            description: $data['description'] ?? null,
            body_part: $data['body_part'] ?? null,
            clinical_info: $data['clinical_info'] ?? null,
            priority: $data['priority'] ?? 'normal',
            doctor_notes: $data['doctor_notes'] ?? null,
            details: $details,
        );
    }

    public function toArray(): array
    {
        return [
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'service_provider_id' => $this->service_provider_id,
            'provider_type_id' => $this->provider_type_id,
            'request_type' => $this->request_type,
            'title' => $this->title,
            'branch_id' => $this->branch_id,
            'appointment_id' => $this->appointment_id,
            'description' => $this->description,
            'body_part' => $this->body_part,
            'clinical_info' => $this->clinical_info,
            'priority' => $this->priority,
            'doctor_notes' => $this->doctor_notes,
            'details' => $this->details,
            'status' => 'pending',
        ];
    }
}
