<?php

namespace App\Services\Oncology;

use App\Enums\Oncology\CycleStatus;
use App\Models\OncologyAdverseEvent;
use App\Models\OncologyLabResult;
use App\Models\OncologyProfile;
use App\Models\OncologySymptomReport;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;

class OncologyDashboardService
{
    /**
     * Gather tenant- and branch-scoped KPIs, chart datasets, and clinical triage queues for the Oncology Dashboard.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(int $doctorId, ?int $branchId): array
    {
        $profileQuery = OncologyProfile::withoutGlobalScope('branch')
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $planQuery = OncologyTreatmentPlan::withoutGlobalScope('branch')
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $cycleQuery = OncologyTreatmentCycle::withoutGlobalScope('branch')
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $labQuery = OncologyLabResult::withoutGlobalScope('branch')
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $aeQuery = OncologyAdverseEvent::withoutGlobalScope('branch')
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $symptomQuery = OncologySymptomReport::query()
            ->where('doctor_id', $doctorId)
            ->whereNull('reviewed_at')
            ->when($branchId, fn ($q) => $q->whereHas('patient', fn ($pq) => $pq->withoutGlobalScopes()->where('branch_id', $branchId)));

        $symptomReports = (clone $symptomQuery)
            ->with('patient')
            ->orderByDesc('is_urgent')
            ->latest()
            ->take(50)
            ->get();

        $pendingLabAlerts = (clone $labQuery)
            ->with('patient')
            ->where('requires_doctor_review', true)
            ->whereNull('reviewed_at')
            ->orderByRaw("CASE WHEN flag IN ('critical_low','critical_high') THEN 0 WHEN flag IN ('warning_low','warning_high','not_evaluated') THEN 1 ELSE 2 END")
            ->latest('test_date')
            ->take(50)
            ->get();

        $upcomingOrDelayedCycles = (clone $cycleQuery)
            ->with(['patient', 'treatmentPlan'])
            ->whereIn('status', [CycleStatus::Scheduled->value, CycleStatus::Delayed->value, CycleStatus::InProgress->value])
            ->orderByRaw("CASE WHEN status = 'delayed' THEN 0 WHEN status = 'in_progress' THEN 1 ELSE 2 END ASC")
            ->orderBy('scheduled_date')
            ->take(15)
            ->get();

        $activeSevereEvents = (clone $aeQuery)
            ->with('patient')
            ->whereIn('outcome', ['ongoing', 'resolving'])
            ->orderByDesc('ctcae_grade')
            ->latest('onset_date')
            ->take(10)
            ->get();

        $recentProfiles = (clone $profileQuery)
            ->with('patient')
            ->latest('updated_at')
            ->take(10)
            ->get();

        $stats = [
            'oncology_patients_count' => (clone $profileQuery)->count(),
            'active_treatment_plans' => (clone $planQuery)->where('status', 'active')->count(),
            'delayed_cycles_count' => (clone $cycleQuery)->where('status', CycleStatus::Delayed->value)->count(),
            'pending_lab_alerts_count' => (clone $labQuery)->where('requires_doctor_review', true)->whereNull('reviewed_at')->count(),
            'critical_lab_alerts_count' => (clone $labQuery)->where('requires_doctor_review', true)->whereNull('reviewed_at')->whereIn('flag', ['critical_low', 'critical_high'])->count(),
            'severe_adverse_events_count' => (clone $aeQuery)->where('ctcae_grade', '>=', 3)->whereIn('outcome', ['ongoing', 'resolving'])->count(),
            'total_active_adverse_events_count' => (clone $aeQuery)->whereIn('outcome', ['ongoing', 'resolving'])->count(),
            'symptom_reports_count' => (clone $symptomQuery)->count(),
            'urgent_symptom_reports_count' => (clone $symptomQuery)->where('is_urgent', true)->count(),
            'upcoming_cycles_count' => (clone $cycleQuery)->whereIn('status', [CycleStatus::Scheduled->value, CycleStatus::InProgress->value, CycleStatus::Delayed->value])->count(),
        ];

        $stats['urgent_total_count'] = $stats['urgent_symptom_reports_count']
            + $stats['critical_lab_alerts_count']
            + $stats['delayed_cycles_count']
            + $stats['severe_adverse_events_count'];

        // Chart 1: Disease status distribution (Donut)
        $rawDiseaseCounts = (clone $profileQuery)
            ->selectRaw('disease_status, COUNT(*) as aggregate')
            ->groupBy('disease_status')
            ->pluck('aggregate', 'disease_status')
            ->all();

        $diseaseStatusMeta = [
            'active' => ['label' => 'نشط تحت العلاج', 'color' => '#2563EB'],
            'remission' => ['label' => 'هدأة / تحسن كامل', 'color' => '#059669'],
            'progression' => ['label' => 'تقدم المرض', 'color' => '#E11D48'],
            'recurrence' => ['label' => 'انتكاسة', 'color' => '#EA580C'],
            'surveillance' => ['label' => 'مراقبة ومتابعة', 'color' => '#0891B2'],
            'palliative' => ['label' => 'رعاية تلطيفية', 'color' => '#64748B'],
        ];

        $diseaseStatusChart = [
            'labels' => [],
            'values' => [],
            'colors' => [],
            'total' => 0,
        ];

        foreach ($diseaseStatusMeta as $key => $meta) {
            $count = (int) ($rawDiseaseCounts[$key] ?? 0);
            if ($count > 0) {
                $diseaseStatusChart['labels'][] = $meta['label'];
                $diseaseStatusChart['values'][] = $count;
                $diseaseStatusChart['colors'][] = $meta['color'];
                $diseaseStatusChart['total'] += $count;
            }
        }

        // Chart 2: Treatment cycle status distribution (Bar)
        $rawCycleCounts = (clone $cycleQuery)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->all();

        $cycleChartMeta = [
            CycleStatus::Scheduled->value => ['label' => 'مجدولة', 'color' => '#3B82F6'],
            CycleStatus::InProgress->value => ['label' => 'قيد التنفيذ', 'color' => '#6366F1'],
            CycleStatus::Delayed->value => ['label' => 'مؤجلة', 'color' => '#F59E0B'],
            CycleStatus::Completed->value => ['label' => 'مكتملة', 'color' => '#10B981'],
            CycleStatus::Cancelled->value => ['label' => 'ملغاة', 'color' => '#F43F5E'],
            CycleStatus::Skipped->value => ['label' => 'متخطاة', 'color' => '#94A3B8'],
        ];

        $cycleStatusChart = [
            'labels' => [],
            'values' => [],
            'colors' => [],
            'total' => 0,
        ];

        foreach ($cycleChartMeta as $key => $meta) {
            $count = (int) ($rawCycleCounts[$key] ?? 0);
            $cycleStatusChart['labels'][] = $meta['label'];
            $cycleStatusChart['values'][] = $count;
            $cycleStatusChart['colors'][] = $meta['color'];
            $cycleStatusChart['total'] += $count;
        }

        $diseaseStatusCounts = $rawDiseaseCounts;

        return compact(
            'stats',
            'recentProfiles',
            'pendingLabAlerts',
            'upcomingOrDelayedCycles',
            'activeSevereEvents',
            'symptomReports',
            'diseaseStatusCounts',
            'diseaseStatusChart',
            'cycleStatusChart',
        );
    }
}
