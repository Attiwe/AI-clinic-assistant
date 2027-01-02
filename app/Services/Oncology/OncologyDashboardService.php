<?php

namespace App\Services\Oncology;

use App\Enums\Oncology\CycleStatus;
use App\Models\OncologyAdverseEvent;
use App\Models\OncologyLabResult;
use App\Models\OncologyProfile;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;

class OncologyDashboardService
{
    /**
     * Gather tenant- and branch-scoped KPIs and operational queues for the Oncology Dashboard.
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

        $stats = [
            'oncology_patients_count' => (clone $profileQuery)->count(),
            'active_treatment_plans' => (clone $planQuery)->where('status', 'active')->count(),
            'delayed_cycles_count' => (clone $cycleQuery)->where('status', CycleStatus::Delayed->value)->count(),
            'pending_lab_alerts_count' => (clone $labQuery)->where('requires_doctor_review', true)->whereNull('reviewed_at')->count(),
            'severe_adverse_events_count' => (clone $aeQuery)->where('ctcae_grade', '>=', 3)->whereIn('outcome', ['ongoing', 'resolving'])->count(),
        ];

        $recentProfiles = (clone $profileQuery)
            ->with('patient')
            ->latest('updated_at')
            ->take(10)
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
            ->orderByRaw("CASE WHEN status = 'delayed' THEN 0 ELSE 1 END ASC")
            ->orderBy('scheduled_date')
            ->take(8)
            ->get();

        $activeSevereEvents = (clone $aeQuery)
            ->with('patient')
            ->whereIn('outcome', ['ongoing', 'resolving'])
            ->orderByDesc('ctcae_grade')
            ->latest('onset_date')
            ->take(6)
            ->get();

        return compact(
            'stats',
            'recentProfiles',
            'pendingLabAlerts',
            'upcomingOrDelayedCycles',
            'activeSevereEvents',
        );
    }
}
