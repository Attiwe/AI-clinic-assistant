<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Pharmacy;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Plan prices in EGP (matching SubscriptionController).
     *
     * @var array<string, int>
     */
    private const PLAN_PRICES = [
        'trial' => 0,
        'basic' => 999,
        'pro' => 1499,
        'clinic' => 2499,
    ];

    public function index()
    {
        // Subscription breakdown (single query)
        $planCounts = Doctor::query()
            ->select('subscription_plan', DB::raw('COUNT(*) as count'))
            ->groupBy('subscription_plan')
            ->pluck('count', 'subscription_plan')
            ->toArray();

        $stats = [
            'total_doctors' => array_sum($planCounts),
            'trial_doctors' => $planCounts['trial'] ?? 0,
            'basic_doctors' => $planCounts['basic'] ?? 0,
            'pro_doctors' => $planCounts['pro'] ?? 0,
            'clinic_doctors' => $planCounts['clinic'] ?? 0,
            'active_doctors' => Doctor::where('is_active', true)->count(),
            'expired_doctors' => Doctor::where('subscription_ends_at', '<', now())
                ->where('subscription_plan', '!=', 'trial')
                ->count(),
            'total_patients' => Patient::count(),
            'total_appointments' => Appointment::count(),
            'new_doctors_this_week' => Doctor::where('created_at', '>=', now()->startOfWeek())->count(),
            'new_doctors_this_month' => Doctor::where('created_at', '>=', now()->startOfMonth())->count(),
            'pending_doctors_count' => Doctor::pending()->count(),
        ];

        // Pharmacy Network & Prescription Flow Insights
        $allDoctors = Doctor::all();
        $stats['total_pharmacies'] = Pharmacy::count();
        $stats['total_linked_connections'] = $allDoctors->sum(function ($doc) {
            return is_array($doc->default_pharmacy_ids) ? count($doc->default_pharmacy_ids) : 0;
        });
        $stats['total_dispatched_prescriptions'] = DB::table('prescription_pharmacy')->count();
        $stats['total_completed_prescriptions'] = DB::table('prescription_pharmacy')->where('status', 'completed')->count();
        $stats['prescription_fulfillment_rate'] = $stats['total_dispatched_prescriptions'] > 0
            ? round(($stats['total_completed_prescriptions'] / $stats['total_dispatched_prescriptions']) * 100, 1)
            : 0;
        $stats['doctors_without_pharmacies'] = $allDoctors->filter(function ($doc) {
            return empty($doc->default_pharmacy_ids);
        })->count();

        // Accurate monthly revenue calculation
        $stats['estimated_monthly_revenue'] = collect(self::PLAN_PRICES)
            ->map(fn ($price, $plan) => ($planCounts[$plan] ?? 0) * $price)
            ->sum();

        $dateFormatSql = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        // Growth chart data — registrations per month for last 6 months
        $growthData = Doctor::query()
            ->select(
                DB::raw("{$dateFormatSql} as month"),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Fill missing months with 0
        $chartLabels = [];
        $chartValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthKey = now()->subMonths($i)->format('Y-m');
            $monthLabel = now()->subMonths($i)->translatedFormat('M Y');
            $chartLabels[] = $monthLabel;
            $chartValues[] = $growthData[$monthKey] ?? 0;
        }

        // System health alerts
        $systemAlerts = [];

        // Pharmacy activation requests
        $requestedDoctors = Doctor::where('pharmacy_requested', true)
            ->where('pharmacy_enabled', false)
            ->get();

        foreach ($requestedDoctors as $reqDoc) {
            $systemAlerts[] = [
                'type' => 'danger',
                'icon' => '🔔',
                'message' => "طلب تفعيل صيدلية العيادة للطبيب: {$reqDoc->name}",
                'link' => route('admin.doctors.show', $reqDoc),
            ];
        }

        $doctorsWithoutWhatsApp = Doctor::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('whatsapp_phone_number_id')
                    ->orWhere('whatsapp_phone_number_id', '');
            })
            ->count();

        if ($doctorsWithoutWhatsApp > 0) {
            $systemAlerts[] = [
                'type' => 'warning',
                'icon' => '📱',
                'message' => "{$doctorsWithoutWhatsApp} طبيب بدون إعدادات واتساب",
            ];
        }

        $expiringTrials = Doctor::where('subscription_plan', 'trial')
            ->where('created_at', '<=', now()->subDays(11))
            ->where('created_at', '>', now()->subDays(14))
            ->count();

        if ($expiringTrials > 0) {
            $systemAlerts[] = [
                'type' => 'danger',
                'icon' => '⏰',
                'message' => "{$expiringTrials} طبيب بفترة تجريبية تنتهي خلال 3 أيام",
            ];
        }

        $inactiveDoctors = $stats['total_doctors'] - $stats['active_doctors'];
        if ($inactiveDoctors > 0) {
            $systemAlerts[] = [
                'type' => 'info',
                'icon' => '🔒',
                'message' => "{$inactiveDoctors} حساب معطل حالياً",
            ];
        }

        // Business Integration Health Alerts
        if (($stats['doctors_without_pharmacies'] ?? 0) > 0) {
            $systemAlerts[] = [
                'type' => 'warning',
                'icon' => '🏥',
                'message' => "{$stats['doctors_without_pharmacies']} طبيب نشط لم يربط أي صيدلية بحسابه بعد",
            ];
        }

        $pendingPrescriptionsThreshold = now()->subHours(48);
        $delayedPrescriptions = DB::table('prescription_pharmacy')
            ->whereIn('status', ['sent', 'viewed'])
            ->where('created_at', '<', $pendingPrescriptionsThreshold)
            ->count();

        if ($delayedPrescriptions > 0) {
            $systemAlerts[] = [
                'type' => 'danger',
                'icon' => '⚠️',
                'message' => "{$delayedPrescriptions} روشتة معلقة لم تصرف منذ أكثر من 48 ساعة",
            ];
        }

        $recentDoctors = Doctor::latest()->take(5)->get();

        // Pending approval doctors
        $pendingDoctors = Doctor::pending()
            ->select('id', 'name', 'email', 'specialty', 'clinic_name', 'phone', 'created_at')
            ->latest()
            ->get();

        // Calculate top active pharmacies
        $topPharmacies = Pharmacy::all()->map(function ($pharmacy) {
            $received = DB::table('prescription_pharmacy')->where('pharmacy_id', $pharmacy->id)->count();
            $completed = DB::table('prescription_pharmacy')->where('pharmacy_id', $pharmacy->id)->where('status', 'completed')->count();

            // Count doctors who have linked this pharmacy
            $linkedDoctorsCount = Doctor::all()->filter(function ($doc) use ($pharmacy) {
                return is_array($doc->default_pharmacy_ids) && in_array($pharmacy->id, $doc->default_pharmacy_ids);
            })->count();

            return [
                'id' => $pharmacy->id,
                'name' => $pharmacy->name,
                'phone' => $pharmacy->phone,
                'address' => $pharmacy->address,
                'linked_doctors_count' => $linkedDoctorsCount,
                'prescriptions_received' => $received,
                'prescriptions_completed' => $completed,
                'fulfillment_rate' => $received > 0 ? round(($completed / $received) * 100) : 0,
            ];
        })->sortByDesc('prescriptions_received')->take(5)->values()->all();

        return view('admin.dashboard', compact(
            'stats',
            'recentDoctors',
            'pendingDoctors',
            'chartLabels',
            'chartValues',
            'systemAlerts',
            'topPharmacies'
        ));
    }
}
