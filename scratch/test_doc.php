<?php

use App\Models\Doctor;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$doc = Doctor::first();
echo json_encode(['driver' => $doc->whatsapp_driver, 'instance' => $doc->whatsapp_phone_number_id, 'token' => $doc->whatsapp_access_token], JSON_PRETTY_PRINT);
