<?php

return [
    'trial_duration_days' => 14,

    'plans' => [
        'trial' => [
            'name' => 'تجريبي',
            'max_branches' => null,
            'max_pharmacies' => null,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'ai',
                'accounting',
            ],
            'prices' => [
                'monthly' => 0,
                'quarterly' => 0,
            ],
        ],

        'basic' => [
            'name' => 'Starter',
            'max_branches' => 1,
            'max_pharmacies' => 1,
            'features' => [
                'pharmacy',
                'external_pharmacy_connection',
            ],
            'prices' => [
                'monthly' => 999,
                'quarterly' => 2499,
            ],
            'original_prices' => [
                'monthly' => 999,
                'quarterly' => 2997,
            ],
        ],

        'pro' => [
            'name' => 'Pro',
            'max_branches' => 2,
            'max_pharmacies' => 2,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'ai',
                'accounting',
            ],
            'prices' => [
                'monthly' => 1499,
                'quarterly' => 3749,
            ],
            'original_prices' => [
                'monthly' => 1499,
                'quarterly' => 4497,
            ],
        ],

        'clinic' => [
            'name' => 'Clinic',
            'max_branches' => null,
            'max_pharmacies' => null,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'ai',
                'accounting',
            ],
            'prices' => [
                'monthly' => 2499,
                'quarterly' => 6249,
            ],
            'original_prices' => [
                'monthly' => 2499,
                'quarterly' => 7497,
            ],
        ],
    ],
];
