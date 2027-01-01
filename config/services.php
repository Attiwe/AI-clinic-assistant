<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'ai' => [
        'driver' => env('CHAT_AI_DRIVER', 'claude'),
        'api_key' => env('CHAT_AI_KEY'),
        'base_url' => env('CHAT_AI_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('CHAT_AI_MODEL', 'inclusionai/ling-3.0-flash-sante:free'),
        'max_tokens' => (int) env('CHAT_AI_MAX_TOKENS', 1000),
        'anthropic_key' => env('ANTHROPIC_API_KEY'),
        'anthropic_model' => env('ANTHROPIC_MODEL', 'claude-sonnet-4-20250514'),
    ],

    'receptionist' => [
        'webhook_url' => env('RECEPTIONIST_N8N_WEBHOOK_URL'),
        'webhook_secret' => env('RECEPTIONIST_N8N_WEBHOOK_SECRET'),
        'forward_inbound' => (bool) env('RECEPTIONIST_FORWARD_INBOUND', false),
    ],

    'whatsapp_cloud' => [
        'base_url' => env('WHATSAPP_CLOUD_API_URL', 'https://graph.facebook.com/v21.0'),
        'verify_token' => env('WHATSAPP_CLOUD_VERIFY_TOKEN', ''),
        'app_secret' => env('WHATSAPP_CLOUD_APP_SECRET', ''),
    ],

];
