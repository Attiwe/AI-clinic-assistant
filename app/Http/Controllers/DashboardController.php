<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected WhatsAppQuotaService $quotaService
    ) {}

    public function index(Request $request)
    {
        $doctor = current_doctor();
        $doctorId = $doctor->id;
        $today = Carbon::today();
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Today's schedule list
        $todayAppointments = $this->appointmentRepository->getDailySchedule($doctorId, $today);

        // Monthly appointment stats (single query with conditional aggregation)
        $monthlyStats = $doctor->appointments()
            ->whereMonth('appointment_date', $currentMonth)
            ->whereYear('appointment_date', $currentYear)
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

        // Get dynamic appointment trend for the last 7 days (single query instead of 7)
        $startDate = now()->subDays(6)->toDateString();
        $endDate = now()->toDateString();

        $trendCounts = $doctor->appointments()
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $trendData = collect(range(6, 0))->map(function ($i) use ($trendCounts) {
            $date = now()->subDays($i);

            return [
                'day' => $date->translatedFormat('l'), // Full day name in Arabic
                'count' => $trendCounts[$date->toDateString()] ?? 0,
            ];
        });

        // WhatsApp quota stats
        $whatsappQuota = $this->quotaService->getUsageStats($doctor);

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

    public function requestPharmacy(Request $request)
    {
        $doctor = current_doctor();

        if ($doctor->hasFeature('clinic_pharmacy')) {
            return back()->with('info', 'ميزة صيدلية العيادة مفعلة بالفعل لحسابك.');
        }

        $doctor->update(['pharmacy_requested' => true]);

        return back()->with('success', 'تم إرسال طلب تفعيل صيدلية العيادة للإدارة بنجاح.');
    }
}
