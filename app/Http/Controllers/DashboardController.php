<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Contracts\Repositories\FollowUpRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected FollowUpRepositoryInterface $followUpRepository
    ) {}

    public function index(Request $request)
    {
        $doctorId = auth()->id();
        $doctor = auth()->user();
        $today = Carbon::today();

        $todayAppointments = $this->appointmentRepository->getDailySchedule($doctorId, $today);
        $upcomingAppointments = $this->appointmentRepository->getUpcoming($doctorId, 7);
        $pendingFollowUps = $this->followUpRepository->getPending($doctorId);
        $needsReviewFollowUps = $this->followUpRepository->getNeedsReview($doctorId);

        $totalPatients = $doctor->patients()->count();
        $flaggedPatients = $doctor->patients()->where('is_flagged', true)->count();
        $missedAppointments = $doctor->appointments()->where('status', 'missed')->count();
        $monthlyAppointments = $doctor->appointments()
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();
        $completedThisMonth = $doctor->appointments()
            ->where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();
        $followUpResponseRate = $doctor->followUps()
            ->where('status', 'replied')
            ->whereMonth('created_at', now()->month)
            ->count();

        $totalFollowUpsSent = $doctor->followUps()
            ->whereIn('status', ['sent', 'replied', 'escalated'])
            ->whereMonth('created_at', now()->month)
            ->count();

        $responseRate = $totalFollowUpsSent > 0
            ? round(($followUpResponseRate / $totalFollowUpsSent) * 100)
            : 0;

        return view('dashboard.index', [
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
            'pendingFollowUps' => $pendingFollowUps,
            'needsReviewFollowUps' => $needsReviewFollowUps,
            'stats' => [
                'today_count' => $todayAppointments->count(),
                'upcoming_count' => $upcomingAppointments->count(),
                'followup_count' => $pendingFollowUps->count(),
                'review_count' => $needsReviewFollowUps->count(),
                'total_patients' => $totalPatients,
                'flagged_count' => $flaggedPatients,
                'missed_count' => $missedAppointments,
                'monthly_appointments' => $monthlyAppointments,
                'completed_this_month' => $completedThisMonth,
                'follow_up_response_rate' => $responseRate,
            ],
        ]);
    }
}
