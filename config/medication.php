<?php

return [
    /*
    |--------------------------------------------------------------------------
    | VAPID Keys for Web Push Notifications
    |--------------------------------------------------------------------------
    |
    | These keys are required to sign Web Push payloads.
    | Generate them with WebPush::generateVapidKeys() or openssl/npx web-push.
    |
    */
    'vapid' => [
        'public_key' => env('VAPID_PUBLIC_KEY', ''),
        'private_key' => env('VAPID_PRIVATE_KEY', ''),
        'subject' => env('VAPID_SUBJECT', env('APP_URL', 'mailto:admin@example.com')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Medication Adherence Settings
    |--------------------------------------------------------------------------
    */
    'adherence_warning_threshold' => (float) env('MEDICATION_ADHERENCE_WARNING_THRESHOLD', 80.0),

    /*
    |--------------------------------------------------------------------------
    | Optional WhatsApp Reminders Feature Flag
    |--------------------------------------------------------------------------
    */
    'whatsapp_reminders_enabled' => (bool) env('MEDICATION_WHATSAPP_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Snooze Settings (Minutes)
    |--------------------------------------------------------------------------
    */
    'snooze_minutes' => (int) env('MEDICATION_SNOOZE_MINUTES', 10),

    /*
    |--------------------------------------------------------------------------
    | Dose Generation Window (Hours in advance)
    |--------------------------------------------------------------------------
    */
    'dose_generation_horizon_hours' => (int) env('MEDICATION_DOSE_HORIZON_HOURS', 24),
];
