<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;

class StaffDashboardController extends Controller
{
    public function index()
    {
        /** @var StaffMember $staff */
        $staff = auth('staff')->user();
        $doctor = $staff->doctor;
        $branch = $staff->branch;
        $today = Carbon::today();

        // Today's appointments for the staff member's branch
        $todayAppointments = $doctor->appointments()
            ->withoutGlobalScope('branch')
            ->where('branch_id', $branch->id)
            ->whereDate('appointment_date', $today)
            ->with('patient')
            ->orderBy('appointment_time')
            ->get();

        $monthlyStats = $doctor->appointments()
            ->withoutGlobalScope('branch')
            ->where('branch_id', $branch->id)
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status = 'missed' THEN 1 ELSE 0 END) as missed
            ")
            ->first();

        $monthlyAppointments = $monthlyStats->total ?? 0;
        $completedThisMonth = $monthlyStats->completed ?? 0;
        $cancelledThisMonth = $monthlyStats->cancelled ?? 0;
        $missedThisMonth = (int) ($monthlyStats->missed ?? 0);
        $scheduledThisMonth = (int) max(0, $monthlyAppointments - $completedThisMonth - $cancelledThisMonth - $missedThisMonth);

        $distributionData = [
            'completed' => (int) $completedThisMonth,
            'cancelled' => (int) $cancelledThisMonth,
            'missed' => (int) $missedThisMonth,
            'scheduled' => (int) $scheduledThisMonth,
        ];

        $whatsappQuota = null;
        if (class_exists(WhatsAppQuotaService::class)) {
            try {
                $quotaService = app(WhatsAppQuotaService::class);
                $whatsappQuota = $quotaService->getUsageStats($doctor);
            } catch (\Throwable $e) {
                // Fail-safe
            }
        }

        return view('dashboard.index', [
            'todayAppointments' => $todayAppointments,
            'trendData' => collect(),
            'distributionData' => $distributionData,
            'whatsappQuota' => $whatsappQuota,
            'stats' => [
                'monthly_appointments' => $monthlyAppointments,
            ],
        ]);
    }
}
