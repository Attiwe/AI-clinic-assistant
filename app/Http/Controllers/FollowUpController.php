<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Models\FollowUp;
use App\Services\FollowUpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FollowUpController extends Controller
{
    public function __construct(
        protected FollowUpRepositoryInterface $followUpRepository,
        protected FollowUpService $followUpService
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', FollowUp::class);

        $pending = $this->followUpRepository->paginatePending(auth()->id());
        $needsReview = $this->followUpRepository->paginateNeedsReview(auth()->id());

        return view('follow-ups.index', compact('pending', 'needsReview'));
    }

    public function show(FollowUp $followUp)
    {
        Gate::authorize('view', $followUp);
        $followUp->load(['patient', 'appointment']);

        return view('follow-ups.show', compact('followUp'));
    }

    public function markReviewed(FollowUp $followUp)
    {
        Gate::authorize('markReviewed', $followUp);

        $this->followUpService->markReviewed($followUp);

        return back()->with('success', 'تم مراجعة رد المريض.');
    }
}
