<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Repositories\ServiceRequestRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private ServiceRequestRepository $repository,
    ) {}

    public function index(): View
    {
        $provider = Auth::guard('provider')->user();
        $stats = $this->repository->getStatsForProvider($provider->id);

        $recentRequests = $this->repository->getForProvider($provider->id, [], 10);

        return view('provider.dashboard', compact('provider', 'stats', 'recentRequests'));
    }
}
