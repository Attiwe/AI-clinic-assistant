<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;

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
            ->with(['patient.conditions', 'patient.medicalInfo', 'patient.appointments'])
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

        // Get dynamic appointment trend for the last 7 days (branch-scoped)
        $startDate = now()->subDays(6)->toDateString();
        $endDate = now()->toDateString();

        $trendCounts = $doctor->appointments()
            ->withoutGlobalScope('branch')
            ->where('branch_id', $branch->id)
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $trendData = collect(range(6, 0))->map(function ($i) use ($trendCounts) {
            $date = now()->subDays($i);

            return [
                'day' => $date->translatedFormat('l'),
                'count' => $trendCounts[$date->toDateString()] ?? 0,
            ];
        });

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
            'trendData' => $trendData,
            'distributionData' => $distributionData,
            'whatsappQuota' => $whatsappQuota,
            'stats' => [
                'monthly_appointments' => $monthlyAppointments,
            ],
        ]);
    }

    /**
     * Redirect staff to their first permitted page when they don't have dashboard access.
     */
    public function redirectToFirstAllowedPage(): RedirectResponse
    {
        $permissionRouteMap = [
            'patients.view' => 'patients.index',
            'appointments.view' => 'appointments.index',
            'follow_ups.view' => 'follow-ups.index',
            'receptionist_inbox.view' => 'receptionist-inbox.index',
            'radiologies.view' => 'radiologies.global-index',
            'medical_requests.view' => 'medical-requests.global-index',
            'accounting.view' => 'accounting.dashboard',
            'expenses.view' => 'expenses.index',
            'cash_register.view' => 'cash-register.today',
            'clinic_pharmacy.view' => 'clinic-medicines.index',
            'sales.view' => 'clinic-sales.index',
            'notifications.view' => 'notifications.index',
        ];

        foreach ($permissionRouteMap as $permission => $routeName) {
            if (staff_can($permission)) {
                return redirect()->route($routeName);
            }
        }

        // No permissions at all — show a 403
        abort(403, 'ليس لديك صلاحية للوصول إلى أي صفحة. تواصل مع مدير العيادة.');
    }
}
