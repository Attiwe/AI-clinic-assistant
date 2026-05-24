<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$url = 'http://127.0.0.1:8099/chat/findContacts/clinic_instance';
$payload = ['where' => ['id' => '221070707658864@lid']];
$response = Illuminate\Support\Facades\Http::withHeaders(['apikey' => 'SUPER_SECRET_EVO_KEY_123'])->post($url, $payload);
echo $response->body();
