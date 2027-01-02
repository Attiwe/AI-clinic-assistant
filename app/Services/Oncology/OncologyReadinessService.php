<?php

namespace App\Services\Oncology;

use App\Models\OncologySymptomReport;
use App\Models\Patient;

class OncologyReadinessService
{
    public function latestLabs(Patient $patient)
    {
        return $patient->oncologyLabResults()->reorder()->orderByDesc('test_date')->orderByDesc('id')->get()
            ->unique(fn ($l) => strtoupper($l->test_code));
    }

    /**
     * Points the doctor must see before recording a cycle as given.
     *
     * @return array<int, string>
     */
    public function concerns(Patient $patient): array
    {
        $labs = $this->latestLabs($patient)->keyBy(fn ($l) => strtoupper($l->test_code));
        $days = (int) config('oncology.readiness_lab_max_age_days');
        $concerns = [];

        foreach (config('oncology.readiness_tests') as $code) {
            $lab = $labs->get($code);

            if (! $lab || $lab->test_date->lt(today()->subDays($days))) {
                $concerns[] = "لا توجد نتيجة {$code} خلال آخر {$days} أيام.";
            } elseif ($lab->flag->isCritical()) {
                $concerns[] = "نتيجة {$code} حرجة.";
            }
        }

        $unreviewed = $patient->oncologyLabResults()->where('requires_doctor_review', true)->whereNull('reviewed_at')->count();
        if ($unreviewed) {
            $concerns[] = "يوجد {$unreviewed} تنبيه تحاليل لم تتم مراجعته.";
        }

        $severe = $patient->oncologyAdverseEvents()->where('ctcae_grade', '>=', 3)->whereIn('outcome', ['ongoing', 'resolving'])->count();
        if ($severe) {
            $concerns[] = "يوجد {$severe} أعراض جانبية نشطة من الدرجة 3 أو أعلى.";
        }

        $dose = app(OncologyCumulativeDoseService::class)->doxorubicin($patient);
        if ($dose['relevant']) {
            if ($dose['total'] >= $dose['limit'] * config('oncology.doxorubicin_warning_ratio')) {
                $concerns[] = "الجرعة التراكمية لـ Doxorubicin {$dose['total']} من حد {$dose['limit']} mg/m².";
            }
            if ($dose['uncounted'] || $dose['prior'] === null) {
                $concerns[] = 'الجرعة التراكمية لـ Doxorubicin غير مكتملة (تعرض سابق غير مسجل أو دورات بلا جرعة).';
            }
        }

        $urgent = OncologySymptomReport::where('doctor_id', $patient->doctor_id)->where('patient_id', $patient->id)
            ->where('is_urgent', true)->whereNull('reviewed_at')->count();
        if ($urgent) {
            $concerns[] = "يوجد {$urgent} بلاغ أعراض طارئ لم تتم مراجعته.";
        }

        return $concerns;
    }
}
