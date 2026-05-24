<?php

use App\Models\Doctor;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$doc = Doctor::first();
$doc->whatsapp_driver = 'evolution';
$doc->whatsapp_phone_number_id = config('services.evolution.instance');
$doc->whatsapp_access_token = config('services.evolution.api_key');
$doc->save();
echo "Updated doctor.\n";
