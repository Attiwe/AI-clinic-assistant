<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Models\MedicalRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display center dashboard statistics and recent requests.
     */
    public function index()
    {
        $provider = Auth::guard('service_provider')->user();
        if (! $provider) {
            return redirect()->route('service-provider.login');
        }

        $totalRequests = MedicalRequest::forServiceProvider($provider->id)->count();

        $pendingCount = MedicalRequest::forServiceProvider($provider->id)
            ->byStatus('pending')
            ->count();

        $inProgressCount = MedicalRequest::forServiceProvider($provider->id)
            ->whereIn('status', ['received', 'under_review', 'in_progress'])
            ->count();

        $completedCount = MedicalRequest::forServiceProvider($provider->id)
            ->byStatus('completed')
            ->count();

        $recentRequests = MedicalRequest::forServiceProvider($provider->id)
            ->with(['patient', 'doctor'])
            ->latest()
            ->take(10)
            ->get();

        return view('service-provider.dashboard', compact(
            'totalRequests',
            'pendingCount',
            'inProgressCount',
            'completedCount',
            'recentRequests'
        ));
    }
}
