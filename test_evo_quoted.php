<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$url = 'http://127.0.0.1:8099/message/sendText/clinic_instance';

$payload = [
    'number' => '221070707658864@lid', 
    'text' => 'This is a test reply using quoted message to bypass exists check.',
    'options' => [
        'delay' => 1200,
        'quoted' => [
            'key' => [
                'remoteJid' => '221070707658864@lid',
                'fromMe' => false,
                'id' => 'AC667E067BDB002DA4046AFD310891B4' // The message ID from the user's log
            ],
            'message' => [
                'conversation' => 'حجز'
            ]
        ]
    ]
];
$response = Illuminate\Support\Facades\Http::withHeaders(['apikey' => 'SUPER_SECRET_EVO_KEY_123'])->post($url, $payload);
echo "Status: " . $response->status() . "\n";
echo "Body: " . $response->body() . "\n";
