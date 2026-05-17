<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_doctors' => Doctor::count(),
            'trial_doctors' => Doctor::where('subscription_plan', 'trial')->count(),
            'pro_doctors' => Doctor::where('subscription_plan', 'pro')->count(),
            'expired_doctors' => Doctor::where('subscription_ends_at', '<', now())->count(),
            'active_doctors' => Doctor::where('is_active', true)->count(),
        ];

        // Estimated Revenue (simplified)
        // Assume PRO is 500 EGP/month
        $stats['estimated_monthly_revenue'] = $stats['pro_doctors'] * 500;

        $recentDoctors = Doctor::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentDoctors'));
    }
}
