<?php

namespace App\Mcp\Tools;

use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use App\Services\AvailableSlotService;
use Carbon\Carbon;
use InvalidArgumentException;

class GetAvailableSlotsTool implements McpToolInterface
{
    public function __construct(
        protected AvailableSlotService $availableSlotService
    ) {}

    public function name(): string
    {
        return 'get_available_slots';
    }

    public function description(): string
    {
        return 'الاستعلام عن الفترات الزمنية المتاحة لحجز المواعيد في تاريخ محدد للطبيب والفرع الحالي.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'date' => [
                    'type' => 'string',
                    'description' => 'التاريخ المراد الاستعلام عن مواعيده المتاحة بصيغة YYYY-MM-DD',
                ],
            ],
            'required' => ['date'],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        if (empty($arguments['date'])) {
            throw new InvalidArgumentException('حقل date مطلوب بصيغة YYYY-MM-DD.');
        }

        try {
            $parsedDate = Carbon::parse(trim((string) $arguments['date']))->toDateString();
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('صيغة التاريخ غير صالحة. يرجى استخدام الصيغة YYYY-MM-DD.');
        }

        $result = $this->availableSlotService->getAvailableSlotsForDoctorAndDate(
            doctor: $context->doctor(),
            date: $parsedDate,
            excludeId: null,
            branchId: $context->branchId()
        );

        if (! empty($result['closed'])) {
            return [
                'date' => $parsedDate,
                'branch_id' => $context->branchId(),
                'branch_name' => $context->currentBranch()->name,
                'is_closed' => true,
                'message' => 'العيادة مغلقة في هذا اليوم بناءً على جدول ساعات العمل.',
                'available_slots' => [],
                'total_available' => 0,
            ];
        }

        if (! empty($result['no_working_hours'])) {
            return [
                'date' => $parsedDate,
                'branch_id' => $context->branchId(),
                'branch_name' => $context->currentBranch()->name,
                'is_closed' => true,
                'message' => 'لم يتم إعداد ساعات العمل للطبيب حتى الآن.',
                'available_slots' => [],
                'total_available' => 0,
            ];
        }

        $slots = $result['slots'] ?? [];
        $availableSlots = array_values(array_filter($slots, fn ($s) => ! empty($s['is_available'])));

        return [
            'date' => $parsedDate,
            'branch_id' => $context->branchId(),
            'branch_name' => $context->currentBranch()->name,
            'is_closed' => false,
            'total_slots' => count($slots),
            'total_available' => count($availableSlots),
            'available_slots' => array_map(fn ($s) => [
                'time' => $s['time'],
                'formatted_time' => $s['formatted_time'],
            ], $availableSlots),
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
