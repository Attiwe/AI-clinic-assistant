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
        $today = Carbon::today();

        $todayAppointments = $this->appointmentRepository->getDailySchedule($doctorId, $today);
        $upcomingAppointments = $this->appointmentRepository->getUpcoming($doctorId, 7);
        $pendingFollowUps = $this->followUpRepository->getPending($doctorId);
        $needsReviewFollowUps = $this->followUpRepository->getNeedsReview($doctorId);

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
            ]
        ]);
    }
}
