<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$url = 'http://127.0.0.1:8099/instance/logout/clinic_instance';
$response = Illuminate\Support\Facades\Http::withHeaders(['apikey' => 'SUPER_SECRET_EVO_KEY_123'])->delete($url);
echo "Status: " . $response->status() . "\n";
echo "Body: " . $response->body() . "\n";
