<?php

use App\Models\Doctor;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$doc = Doctor::first();
print_r($doc->toArray());
