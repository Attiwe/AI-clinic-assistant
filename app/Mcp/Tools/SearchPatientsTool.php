<?php

namespace App\Mcp\Tools;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use InvalidArgumentException;

class SearchPatientsTool implements McpToolInterface
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository
    ) {}

    public function name(): string
    {
        return 'search_patients';
    }

    public function description(): string
    {
        return 'البحث عن المرضى التابعين للطبيب الحالي بالاسم أو رقم الهاتف مع دعم التقسيم لصفحات.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => [
                    'type' => 'string',
                    'description' => 'كلمة البحث (اسم المريض أو رقم الهاتف)',
                ],
                'page' => [
                    'type' => 'integer',
                    'description' => 'رقم الصفحة (افتراضياً: 1)',
                    'minimum' => 1,
                    'default' => 1,
                ],
                'per_page' => [
                    'type' => 'integer',
                    'description' => 'عدد النتائج في كل صفحة (بحد أقصى: 50، افتراضياً: 10)',
                    'minimum' => 1,
                    'maximum' => 50,
                    'default' => 10,
                ],
            ],
            'required' => ['query'],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        $query = trim((string) ($arguments['query'] ?? ''));
        if ($query === '') {
            throw new InvalidArgumentException('حقل query مطلوب ولا يمكن أن يكون فارغاً.');
        }

        if (mb_strlen($query) > 100) {
            throw new InvalidArgumentException('نص البحث طويل جداً (الحد الأقصى 100 حرف).');
        }

        $perPage = isset($arguments['per_page']) ? (int) $arguments['per_page'] : 10;
        if ($perPage < 1 || $perPage > 50) {
            $perPage = 10;
        }

        $page = isset($arguments['page']) ? (int) $arguments['page'] : 1;
        if ($page < 1) {
            $page = 1;
        }

        // Set page resolver for LengthAwarePaginator
        request()->merge(['page' => $page]);

        $paginator = $this->patientRepository->searchForDoctor(
            doctorId: $context->doctor()->id,
            term: $query,
            perPage: $perPage
        );

        $patients = collect($paginator->items())->map(function ($patient) {
            return [
                'id' => $patient->id,
                'name' => $patient->name,
                'phone' => $patient->phone,
                'age' => $patient->computed_age ?? $patient->age,
                'gender' => $patient->gender,
                'blood_type' => $patient->blood_type,
                'last_visit_date' => $patient->last_visit_date?->toDateString(),
                'is_flagged' => (bool) $patient->is_flagged,
            ];
        })->values()->all();

        return [
            'query' => $query,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'count' => count($patients),
            'patients' => $patients,
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
