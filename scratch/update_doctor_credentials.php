<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Doctor;

$doctor = Doctor::first();
if ($doctor) {
    $doctor->whatsapp_phone_number_id = env('EVOLUTION_API_INSTANCE');
    $doctor->whatsapp_access_token = env('EVOLUTION_API_KEY');
    $doctor->save();
    echo "Doctor WhatsApp credentials updated.\n";
} else {
    echo "No doctor found.\n";
}
