<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Models\ClinicMedicine;
use App\Models\ClinicSale;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected FollowUpRepositoryInterface $followUpRepository,
        protected WhatsAppQuotaService $quotaService
    ) {}

    public function index(Request $request)
    {
        $doctorId = auth()->id();
        $doctor = auth()->user();
        $today = Carbon::today();
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $todayAppointments = $this->appointmentRepository->getDailySchedule($doctorId, $today);
        $upcomingAppointments = $this->appointmentRepository->getUpcoming($doctorId, 7);
        $pendingFollowUps = $this->followUpRepository->getPending($doctorId);
        $needsReviewFollowUps = $this->followUpRepository->getNeedsReview($doctorId);

        $totalPatients = $doctor->patients()->count();
        $flaggedPatients = $doctor->patients()->where('is_flagged', true)->count();
        $missedAppointments = $doctor->appointments()->where('status', 'missed')->count();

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

        // Cancellation rate
        $cancellationRate = $monthlyAppointments > 0
            ? round(($cancelledThisMonth / $monthlyAppointments) * 100)
            : 0;

        // Follow-up response rate
        $followUpStats = $doctor->followUps()
            ->whereMonth('created_at', $currentMonth)
            ->selectRaw("
                SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied,
                SUM(CASE WHEN status IN ('sent', 'replied', 'escalated') THEN 1 ELSE 0 END) as total_sent
            ")
            ->first();

        $responseRate = ($followUpStats->total_sent ?? 0) > 0
            ? round(($followUpStats->replied / $followUpStats->total_sent) * 100)
            : 0;

        // New patients this month
        $newPatientsThisMonth = $doctor->patients()
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

        // AI message count this month
        $aiMessagesThisMonth = $doctor->whatsappMessages()
            ->where('is_ai_reply', true)
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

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

        $missedThisMonth = (int) ($monthlyStats->missed ?? 0);
        $scheduledThisMonth = (int) max(0, $monthlyAppointments - $completedThisMonth - $cancelledThisMonth - $missedThisMonth);

        $distributionData = [
            'completed' => (int) $completedThisMonth,
            'cancelled' => (int) $cancelledThisMonth,
            'missed' => (int) $missedThisMonth,
            'scheduled' => (int) $scheduledThisMonth,
        ];

        // WhatsApp quota stats
        $whatsappQuota = $this->quotaService->getUsageStats($doctor);

        // Pharmacy/Sales stats if enabled
        $pharmacyStats = null;
        if ($doctor->pharmacy_enabled) {
            $pharmacyStats = [
                'low_stock_count' => (int) ClinicMedicine::lowStock()->count(),
                'out_of_stock_count' => (int) ClinicMedicine::where('stock_quantity', 0)->count(),
                'sales_today' => (float) ClinicSale::whereDate('sold_at', $today)->sum('paid_amount'),
                'sales_this_month' => (float) ClinicSale::whereMonth('sold_at', $currentMonth)->whereYear('sold_at', $currentYear)->sum('paid_amount'),
            ];
        }

        return view('dashboard.index', [
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
            'pendingFollowUps' => $pendingFollowUps,
            'needsReviewFollowUps' => $needsReviewFollowUps,
            'trendData' => $trendData,
            'distributionData' => $distributionData,
            'whatsappQuota' => $whatsappQuota,
            'pharmacyStats' => $pharmacyStats,
            'stats' => [
                'today_count' => $todayAppointments->whereNotIn('status', ['cancelled', 'missed'])->count(),
                'upcoming_count' => $upcomingAppointments->count(),
                'followup_count' => $pendingFollowUps->count(),
                'review_count' => $needsReviewFollowUps->count(),
                'total_patients' => $totalPatients,
                'flagged_count' => $flaggedPatients,
                'missed_count' => $missedAppointments,
                'monthly_appointments' => $monthlyAppointments,
                'completed_this_month' => $completedThisMonth,
                'follow_up_response_rate' => $responseRate,
                'cancellation_rate' => $cancellationRate,
                'new_patients_this_month' => $newPatientsThisMonth,
                'ai_messages_this_month' => $aiMessagesThisMonth,
            ],
        ]);
    }

    public function requestPharmacy(Request $request)
    {
        $doctor = auth()->user();

        if ($doctor->pharmacy_enabled) {
            return back()->with('info', 'ميزة صيدلية العيادة مفعلة بالفعل لحسابك.');
        }

        $doctor->update(['pharmacy_requested' => true]);

        return back()->with('success', 'تم إرسال طلب تفعيل صيدلية العيادة للإدارة بنجاح.');
    }
}
