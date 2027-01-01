<?php

namespace App\Services\Oncology;

use App\Models\Patient;
use Illuminate\Support\Collection;

class OncologyTimelineService
{
    /**
     * Build a unified, chronological patient oncology journey timeline from real database records.
     *
     * Events covered: diagnosis, staging, biopsy/pathology/IHC/molecular, treatment plans,
     * treatment cycles/sessions, lab results, imaging studies & response assessments,
     * adverse events, and follow-up visits.
     *
     * @return Collection<int, array{
     *     id: string,
     *     date: string,
     *     type: string,
     *     category_label: string,
     *     title: string,
     *     summary: string,
     *     badge: ?string,
     *     color: string,
     *     source_model: string,
     *     source_id: int
     * }>
     */
    public function build(Patient $patient): Collection
    {
        $events = collect();

        $profile = $patient->oncologyProfile;
        if ($profile) {
            if ($profile->diagnosis_date) {
                $events->push([
                    'id' => "diagnosis-{$profile->id}",
                    'date' => $profile->diagnosis_date->format('Y-m-d'),
                    'type' => 'diagnosis',
                    'category_label' => 'التشخيص',
                    'title' => "تشخيص: {$profile->cancer_type}",
                    'summary' => "الموقع الأساسي: {$profile->primary_site}".($profile->histological_type ? " — النوع النسيجي: {$profile->histological_type}" : ''),
                    'badge' => $profile->tumor_grade,
                    'color' => 'rose',
                    'source_model' => 'OncologyProfile',
                    'source_id' => $profile->id,
                ]);
            }

            if ($profile->staging_date || $profile->overall_stage || $profile->tnm_summary) {
                $stageDate = ($profile->staging_date ?? $profile->diagnosis_date ?? $profile->created_at)?->format('Y-m-d');
                if ($stageDate) {
                    $events->push([
                        'id' => "staging-{$profile->id}",
                        'date' => $stageDate,
                        'type' => 'staging',
                        'category_label' => 'تحديد المرحلة',
                        'title' => "تصنيف المرحلة ({$profile->staging_system}): ".($profile->overall_stage ?: $profile->tnm_summary ?: 'محدث'),
                        'summary' => trim(($profile->tnm_summary ? "TNM: {$profile->tnm_summary}. " : '').($profile->has_metastasis ? 'نقائل: '.implode('، ', $profile->metastasis_sites ?? ['موثقة']) : 'لا توجد نقائل موثقة')),
                        'badge' => $profile->overall_stage,
                        'color' => 'purple',
                        'source_model' => 'OncologyProfile',
                        'source_id' => $profile->id,
                    ]);
                }
            }
        }

        // Pathology / Biopsy / IHC / Molecular
        foreach ($patient->oncologyPathologyReports()->get() as $report) {
            $events->push([
                'id' => "pathology-{$report->id}",
                'date' => $report->report_date->format('Y-m-d'),
                'type' => 'biopsy',
                'category_label' => $report->report_type->label(),
                'title' => $report->title,
                'summary' => $report->summary ?: ($report->specimen_site ? "موقع العينة: {$report->specimen_site}" : 'تقرير مرضي مسجل'),
                'badge' => $report->lab_name,
                'color' => 'amber',
                'source_model' => 'OncologyPathologyReport',
                'source_id' => $report->id,
            ]);
        }

        // Treatment Plans
        foreach ($patient->oncologyTreatmentPlans()->get() as $plan) {
            $date = ($plan->start_date ?? $plan->created_at)?->format('Y-m-d');
            if ($date) {
                $events->push([
                    'id' => "plan-{$plan->id}",
                    'date' => $date,
                    'type' => 'treatment_plan',
                    'category_label' => 'خطة علاجية',
                    'title' => $plan->plan_name,
                    'summary' => $plan->modality->label().($plan->total_cycles ? " — {$plan->total_cycles} دورات مخططة" : '').($plan->radiotherapy_total_dose_gy ? " — {$plan->radiotherapy_total_dose_gy} Gy" : ''),
                    'badge' => $plan->status_label,
                    'color' => 'blue',
                    'source_model' => 'OncologyTreatmentPlan',
                    'source_id' => $plan->id,
                ]);
            }
        }

        // Treatment Cycles
        foreach ($patient->oncologyTreatmentCycles()->with('treatmentPlan')->get() as $cycle) {
            $date = ($cycle->actual_date ?? $cycle->scheduled_date)?->format('Y-m-d');
            if ($date) {
                $events->push([
                    'id' => "cycle-{$cycle->id}",
                    'date' => $date,
                    'type' => 'treatment_cycle',
                    'category_label' => 'دورة / جلسة علاج',
                    'title' => ($cycle->treatmentPlan?->plan_name ?? 'خطة علاج')." — دورة {$cycle->cycle_number}".($cycle->session_number > 1 ? " / جلسة {$cycle->session_number}" : ''),
                    'summary' => $cycle->status->label().($cycle->delay_reason ? " — سبب التأجيل: {$cycle->delay_reason}" : '').($cycle->clinical_notes ? " — {$cycle->clinical_notes}" : ''),
                    'badge' => $cycle->status->label(),
                    'color' => $cycle->status->color(),
                    'source_model' => 'OncologyTreatmentCycle',
                    'source_id' => $cycle->id,
                ]);
            }
        }

        // Lab Results
        foreach ($patient->oncologyLabResults()->get() as $lab) {
            $events->push([
                'id' => "lab-{$lab->id}",
                'date' => $lab->test_date->format('Y-m-d'),
                'type' => 'lab',
                'category_label' => $lab->panel_category->label(),
                'title' => "{$lab->test_name}: {$lab->value_numeric} ".($lab->unit ?? ''),
                'summary' => $lab->alert_message ?: $lab->flag->label(),
                'badge' => $lab->flag->label(),
                'color' => $lab->flag->isCritical() ? 'rose' : ($lab->flag->isAlert() ? 'amber' : 'emerald'),
                'source_model' => 'OncologyLabResult',
                'source_id' => $lab->id,
            ]);
        }

        // Imaging Studies & Assessments (reusing existing radiologies!)
        foreach ($patient->radiologies()->with('oncologyAssessment')->get() as $rad) {
            $assessment = $rad->oncologyAssessment;
            $badge = null;
            $extra = '';
            if ($assessment) {
                if ($assessment->recist_category) {
                    $badge = $assessment->recist_category->value;
                    $extra = " | تقييم {$assessment->assessment_system->label()}: {$assessment->recist_category->label()}";
                } elseif ($assessment->deauville_score !== null) {
                    $badge = "Deauville {$assessment->deauville_score}";
                    $extra = " | دوفيل: {$assessment->deauville_score}/5";
                }
            }

            $events->push([
                'id' => "imaging-{$rad->id}",
                'date' => $rad->radiology_date->format('Y-m-d'),
                'type' => 'imaging',
                'category_label' => $rad->type->label(),
                'title' => $rad->title,
                'summary' => ($rad->result ?: 'تقرير تصوير طبي').$extra,
                'badge' => $badge ?? $rad->status->label(),
                'color' => 'indigo',
                'source_model' => 'Radiology',
                'source_id' => $rad->id,
            ]);
        }

        // Adverse Events (CTCAE)
        foreach ($patient->oncologyAdverseEvents()->get() as $ae) {
            $events->push([
                'id' => "ae-{$ae->id}",
                'date' => $ae->onset_date->format('Y-m-d'),
                'type' => 'adverse_event',
                'category_label' => 'أثر جانبي (CTCAE)',
                'title' => $ae->event_term,
                'summary' => $ae->ctcae_grade_label." — {$ae->outcome->label()} — الإجراء: {$ae->action_taken->label()}",
                'badge' => $ae->ctcae_grade ? "Grade {$ae->ctcae_grade}" : null,
                'color' => ($ae->ctcae_grade ?? 0) >= 3 ? 'rose' : 'amber',
                'source_model' => 'OncologyAdverseEvent',
                'source_id' => $ae->id,
            ]);
        }

        // Follow-up visits (reusing existing appointments)
        foreach ($patient->appointments()->reorder('appointment_date', 'desc')->take(30)->get() as $apt) {
            if ($apt->appointment_date) {
                $events->push([
                    'id' => "appointment-{$apt->id}",
                    'date' => $apt->appointment_date->format('Y-m-d'),
                    'type' => 'follow_up',
                    'category_label' => 'زيارة متابعة',
                    'title' => $apt->chief_complaint ?: ($apt->type === 'follow_up' ? 'موعد متابعة' : 'كشف بالعيادة'),
                    'summary' => $apt->diagnosis ?: ($apt->doctor_notes ?: "حالة الموعد: {$apt->status}"),
                    'badge' => $apt->status,
                    'color' => 'slate',
                    'source_model' => 'Appointment',
                    'source_id' => $apt->id,
                ]);
            }
        }

        return $events->sortByDesc('date')->values();
    }
}
