<?php

// Clinical defaults: an oncologist must review these before real use.
return [
    'readiness_tests' => ['ANC', 'PLT', 'HGB'],
    'readiness_lab_max_age_days' => 7,

    // Home symptom reports that are treated as urgent.
    'urgent_temperature_c' => 38.0,
    'urgent_vomiting_per_day' => 6,
    'urgent_diarrhea_per_day' => 7,

    // Lifetime doxorubicin limit and the fraction of it that raises a warning.
    'doxorubicin_limit_mg_m2' => 450,
    'doxorubicin_warning_ratio' => 0.8,
];
