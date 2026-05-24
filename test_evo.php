<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$url = 'http://127.0.0.1:8099/message/sendText/clinic_instance';
$payload = ['number' => '221070707658864@lid', 'text' => 'Test LID'];
$response = Illuminate\Support\Facades\Http::withHeaders(['apikey' => 'SUPER_SECRET_EVO_KEY_123'])->post($url, $payload);
echo $response->body();
