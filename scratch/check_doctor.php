<?php

use App\Models\Doctor;
use Illuminate\Contracts\Console\Kernel;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$doctor = Doctor::first();
echo 'Doctor Email: '.$doctor->email."\n";
