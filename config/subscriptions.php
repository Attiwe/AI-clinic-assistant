<?php

return [
    'trial_duration_days' => 14,

    'plans' => [
        'trial' => [
            'name' => 'تجريبي',
            'max_branches' => null,
            'max_pharmacies' => null,
            'max_medical_centers' => null,
            'max_staff_per_branch' => null,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'service_providers',
                'ai',
                'accounting',
                'staff_management',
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
            'max_medical_centers' => 2,
            'max_staff_per_branch' => 3,
            'features' => [
                'pharmacy',
                'external_pharmacy_connection',
                'service_providers',
                'staff_management',
            ],
            'prices' => [
                'monthly' => 999,
                'quarterly' => 2997,
            ],
        ],

        'pro' => [
            'name' => 'Pro',
            'max_branches' => 2,
            'max_pharmacies' => 2,
            'max_medical_centers' => 4,
            'max_staff_per_branch' => 6,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'service_providers',
                'ai',
                'accounting',
                'staff_management',
            ],
            'prices' => [
                'monthly' => 1499,
                'quarterly' => 4497,
            ],
        ],

        'clinic' => [
            'name' => 'Clinic',
            'max_branches' => null,
            'max_pharmacies' => null,
            'max_medical_centers' => null,
            'max_staff_per_branch' => null,
            'features' => [
                'pharmacy',
                'clinic_pharmacy',
                'sales',
                'external_pharmacy_connection',
                'service_providers',
                'ai',
                'accounting',
                'staff_management',
            ],
            'prices' => [
                'monthly' => 2499,
                'quarterly' => 7497,
            ],
        ],
    ],
];
