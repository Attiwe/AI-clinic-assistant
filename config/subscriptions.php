<?php

return [
    'trial_duration_days' => 14,

    'plans' => [
        'trial' => [
            'name' => 'تجريبي',
            'max_branches' => null,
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
            'name' => 'أساسي',
            'max_branches' => 2,
            'features' => [],
            'prices' => [
                'monthly' => 499,
                'quarterly' => 1200,
            ],
            'original_prices' => [
                'monthly' => 499,
                'quarterly' => 1500,
            ],
        ],

        'pro' => [
            'name' => 'احترافي',
            'max_branches' => null,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'ai',
                'accounting',
            ],
            'prices' => [
                'monthly' => 800,
                'quarterly' => 2200,
            ],
            'original_prices' => [
                'monthly' => 800,
                'quarterly' => 2400,
            ],
        ],

        'clinic' => [
            'name' => 'عيادة متكاملة',
            'max_branches' => null,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'ai',
                'accounting',
            ],
            'prices' => [
                'monthly' => 800,
                'quarterly' => 2200,
            ],
            'original_prices' => [
                'monthly' => 800,
                'quarterly' => 2400,
            ],
        ],
    ],
];
