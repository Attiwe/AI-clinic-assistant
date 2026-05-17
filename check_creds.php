<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$doctor = \App\Models\Doctor::first();
if ($doctor) {
    echo "Current Token: " . $doctor->whatsapp_access_token . "\n";
    echo "Current ID: " . $doctor->whatsapp_phone_number_id . "\n";
}
