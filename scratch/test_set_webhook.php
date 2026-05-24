<?php

use Illuminate\Support\Facades\Http;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$apiUrl = rtrim(config('services.evolution.api_url'), '/');
$instance = config('services.evolution.instance');
$apiKey = config('services.evolution.api_key');

$payload = [
    'webhook' => [
        'enabled' => true,
        'url' => 'http://127.0.0.1:8000/webhook/whatsapp',
        'byEvents' => false,
        'base64' => false,
        'events' => [
            'MESSAGES_UPSERT',
        ],
    ],
];

$res = Http::withHeaders([
    'apikey' => $apiKey,
    'Content-Type' => 'application/json',
])->post($apiUrl.'/webhook/set/'.$instance, $payload);

echo "\nSTATUS: ".$res->status()."\n";
echo "RESPONSE:\n";
echo json_encode($res->json(), JSON_PRETTY_PRINT);
