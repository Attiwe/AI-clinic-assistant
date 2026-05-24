<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$url = 'http://127.0.0.1:8099/message/sendText/clinic_instance';
// Trying to bypass the exists check by setting delay or checkNumber false if that exists
$payload = [
    'number' => '221070707658864@lid', 
    'text' => 'Test LID with options',
    'options' => [
        'delay' => 1200,
        'presence' => 'composing'
    ]
];
$response = Illuminate\Support\Facades\Http::withHeaders(['apikey' => 'SUPER_SECRET_EVO_KEY_123'])->post($url, $payload);
echo $response->body();
