<?php

namespace App\Mcp\Tools;

use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use App\Services\AccountingService;
use Carbon\Carbon;
use InvalidArgumentException;

class GetFinancialSummaryTool implements McpToolInterface
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    public function name(): string
    {
        return 'get_financial_summary';
    }

    public function description(): string
    {
        return 'استخراج ملخص مالي شامل (الإيرادات والمصروفات وصافي الأرباح) لفترة محددة ضمن الفرع الحالي للطبيب.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'start_date' => [
                    'type' => 'string',
                    'description' => 'تاريخ بداية الفترة بصيغة YYYY-MM-DD (افتراضياً: بداية الشهر الحالي)',
                ],
                'end_date' => [
                    'type' => 'string',
                    'description' => 'تاريخ نهاية الفترة بصيغة YYYY-MM-DD (افتراضياً: اليوم)',
                ],
            ],
            'required' => [],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        $startStr = isset($arguments['start_date'])
            ? trim((string) $arguments['start_date'])
            : now()->startOfMonth()->toDateString();

        $endStr = isset($arguments['end_date'])
            ? trim((string) $arguments['end_date'])
            : today()->toDateString();

        try {
            $startDate = Carbon::parse($startStr)->toDateString();
            $endDate = Carbon::parse($endStr)->toDateString();
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('صيغة التاريخ غير صالحة، يرجى استخدام الصيغة YYYY-MM-DD.');
        }

        if ($startDate > $endDate) {
            throw new InvalidArgumentException('تاريخ البداية لا يمكن أن يكون بعد تاريخ النهاية.');
        }

        $summary = $this->accountingService->getFinancialSummary(
            doctorId: $context->doctor()->id,
            from: $startDate,
            to: $endDate
        );

        return [
            'branch_id' => $context->branchId(),
            'branch_name' => $context->currentBranch()->name,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'total_income' => $summary['total_income'] ?? 0.0,
            'total_expenses' => $summary['total_expenses'] ?? 0.0,
            'total_refunds' => $summary['total_refunds'] ?? 0.0,
            'net_profit' => $summary['net_profit'] ?? 0.0,
            'by_category' => $summary['by_category'] ?? [],
            'by_payment_method' => $summary['by_payment_method'] ?? [],
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
