<?php

namespace App\Mcp\Tools;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use App\Models\Patient;
use App\Services\AiContextBuilderService;
use InvalidArgumentException;

class GetPatientAiSummaryTool implements McpToolInterface
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository,
        protected AiContextBuilderService $aiContextBuilder
    ) {}

    public function name(): string
    {
        return 'get_patient_ai_summary';
    }

    public function description(): string
    {
        return 'توليد ملخص سريري سريدي ومعلومات متكاملة عن حالة المريض الصحية وسجل زياراته وخطته العلاجية.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'patient_id' => [
                    'type' => 'integer',
                    'description' => 'المعرّف الرقمي للمريض المراد تلخيص حالته',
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

        if (! $patient || $patient->doctor_id !== $context->doctor()->id) {
            throw new InvalidArgumentException("المريض رقم [{$patientId}] غير موجود أو غير مصرح بالوصول إلى بياناته.");
        }

        $summaryText = $this->aiContextBuilder->buildPortalContext($patient);

        return [
            'patient_id' => $patient->id,
            'name' => $patient->name,
            'age' => $patient->computed_age ?? $patient->age,
            'gender' => $patient->gender,
            'clinical_summary' => $summaryText,
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
