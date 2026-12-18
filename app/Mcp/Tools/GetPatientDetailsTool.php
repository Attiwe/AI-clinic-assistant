<?php

namespace App\Mcp\Tools;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use App\Models\Patient;
use InvalidArgumentException;

class GetPatientDetailsTool implements McpToolInterface
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository
    ) {}

    public function name(): string
    {
        return 'get_patient_details';
    }

    public function description(): string
    {
        return 'جلب الملف الطبي الكامل للمريض بما في ذلك التاريخ الطبي والحساسيات والمواعيد السابقة مع التحقق الصارم من التبعية للطبيب.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'patient_id' => [
                    'type' => 'integer',
                    'description' => 'المعرّف الرقمي للمريض (ID)',
                ],
            ],
            'required' => ['patient_id'],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        if (! isset($arguments['patient_id']) || ! is_numeric($arguments['patient_id'])) {
            throw new InvalidArgumentException('حقل patient_id مطلوب ويجب أن يكون رقماً صحيحاً.');
        }

        $patientId = (int) $arguments['patient_id'];

        /** @var Patient|null $patient */
        $patient = $this->patientRepository->findById($patientId);

        // Strict Tenant Isolation: Never expose or confirm existence of another tenant's patient
        if (! $patient || $patient->doctor_id !== $context->doctor()->id) {
            throw new InvalidArgumentException("المريض رقم [{$patientId}] غير موجود أو غير مصرح للطبيب بالوصول إلى بياناته.");
        }

        $patient->loadMissing([
            'medicalInfo',
            'conditions',
            'appointments' => fn ($q) => $q->latest('appointment_date')->take(5),
            'prescriptions' => fn ($q) => $q->latest()->take(5),
        ]);

        $medicalInfo = $patient->medicalInfo;

        return [
            'patient_id' => $patient->id,
            'name' => $patient->name,
            'phone' => $patient->phone,
            'age' => $patient->computed_age ?? $patient->age,
            'gender' => $patient->gender,
            'blood_type' => $patient->blood_type,
            'national_id' => $patient->national_id,
            'address' => $patient->address,
            'emergency_contact_name' => $patient->emergency_contact_name,
            'emergency_contact_phone' => $patient->emergency_contact_phone,
            'last_visit_date' => $patient->last_visit_date?->toDateString(),
            'notes' => $patient->notes,
            'medical_profile' => [
                'chronic_diseases' => $patient->all_chronic_diseases ?? [],
                'allergies' => $patient->all_allergies ?? [],
                'current_medications' => $medicalInfo?->current_medications ?? [],
                'previous_surgeries' => $medicalInfo?->previous_surgeries ?? [],
                'family_history' => $medicalInfo?->family_history ?? [],
            ],
            'recent_appointments' => $patient->appointments->map(function ($apt) {
                return [
                    'id' => $apt->id,
                    'date' => $apt->appointment_date?->format('Y-m-d'),
                    'time' => $apt->appointment_time,
                    'status' => $apt->status,
                    'diagnosis' => $apt->diagnosis,
                    'doctor_notes' => $apt->doctor_notes,
                ];
            })->values()->all(),
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
