<?php

namespace App\Services\Oncology;

use App\Models\Patient;

class OncologyCumulativeDoseService
{
    /**
     * Conventional doxorubicin only; other anthracyclines are not converted.
     *
     * @return array{relevant: bool, total: float, prior: ?float, limit: float, uncounted: int}
     */
    public function doxorubicin(Patient $patient): array
    {
        $prior = $patient->oncologyProfile()->first()?->prior_doxorubicin_mg_m2;
        $total = (float) $prior;
        $uncounted = 0;
        $relevant = $prior > 0;

        foreach ($patient->oncologyTreatmentPlans()->with('cycles')->get() as $plan) {
            $planned = collect($plan->prescribed_drugs)->contains(fn ($d) => $this->matches($d['name'] ?? ''));

            foreach ($plan->cycles->filter(fn ($c) => $c->status->value === 'completed') as $cycle) {
                $given = collect($cycle->administered_drugs);
                // A completed cycle with no record cannot be assumed to contain no drug.
                if ($given->isEmpty() && $planned) {
                    $uncounted++;
                    $relevant = true;
                }

                foreach ($given->filter(fn ($d) => $this->matches($d['name'] ?? '')) as $drug) {
                    $relevant = true;
                    $unit = str_replace([' ', '²'], ['', '2'], strtolower((string) ($drug['unit'] ?? '')));
                    $dose = $drug['dose'] ?? null;

                    if (is_numeric($dose) && $unit === 'mg/m2') {
                        $total += (float) $dose;
                    } elseif (is_numeric($dose) && $unit === 'mg' && $plan->reference_bsa_m2 > 0) {
                        $total += $dose / $plan->reference_bsa_m2;
                    } else {
                        $uncounted++;
                    }
                }
            }
            $relevant = $relevant || $planned;
        }

        return [
            'relevant' => $relevant,
            'total' => round($total, 1),
            'prior' => $prior === null ? null : (float) $prior,
            'limit' => (float) config('oncology.doxorubicin_limit_mg_m2'),
            'uncounted' => $uncounted,
        ];
    }

    protected function matches(string $name): bool
    {
        $name = mb_strtolower($name);

        if (str_contains($name, 'liposom')) {
            return false;
        }

        return str_contains($name, 'doxorubicin') || str_contains($name, 'adriamycin') || str_contains($name, 'دوكسوروبيسين');
    }
}
