<?php

namespace App\Mcp\Tools;

use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use App\Models\Appointment;
use Carbon\Carbon;
use InvalidArgumentException;

class GetDailyScheduleTool implements McpToolInterface
{
    public function name(): string
    {
        return 'get_daily_schedule';
    }

    public function description(): string
    {
        return 'عرض جدول المواعيد لليوم الحالي أو تاريخ محدد للطبيب في الفرع الحالي مع تفاصيل المرضى وحالة الحجز.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'date' => [
                    'type' => 'string',
                    'description' => 'التاريخ المراد عرض جدول مواعيده بصيغة YYYY-MM-DD (افتراضياً: تاريخ اليوم)',
                ],
            ],
            'required' => [],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        $dateStr = isset($arguments['date']) ? trim((string) $arguments['date']) : today()->toDateString();

        try {
            $parsedDate = Carbon::parse($dateStr)->toDateString();
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('صيغة التاريخ غير صحيحة، يرجى استخدام الصيغة: YYYY-MM-DD');
        }

        $appointments = Appointment::with(['patient'])
            ->where('doctor_id', $context->doctor()->id)
            ->where('branch_id', $context->branchId())
            ->whereDate('appointment_date', $parsedDate)
            ->orderBy('appointment_time', 'asc')
            ->get();

        $items = $appointments->map(function ($apt) {
            return [
                'appointment_id' => $apt->id,
                'patient_id' => $apt->patient_id,
                'patient_name' => $apt->patient?->name ?? 'غير محدد',
                'patient_phone' => $apt->patient?->phone ?? 'غير محدد',
                'time' => $apt->appointment_time,
                'status' => $apt->status,
                'type' => $apt->type,
                'chief_complaint' => $apt->chief_complaint,
                'fee' => (float) ($apt->fee ?? 0),
                'payment_status' => $apt->payment_status,
                'notes' => $apt->notes,
            ];
        })->values()->all();

        $completedCount = $appointments->where('status', 'completed')->count();
        $waitingCount = $appointments->whereIn('status', ['scheduled', 'confirmed', 'rescheduled'])->count();
        $cancelledCount = $appointments->whereIn('status', ['cancelled', 'missed'])->count();

        return [
            'branch_id' => $context->branchId(),
            'branch_name' => $context->currentBranch()->name,
            'date' => $parsedDate,
            'total_appointments' => $appointments->count(),
            'waiting_count' => $waitingCount,
            'completed_count' => $completedCount,
            'cancelled_count' => $cancelledCount,
            'appointments' => $items,
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
