<?php

use App\Http\Controllers\PatientController;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Contracts\Console\Kernel;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$patient = Patient::find(601);
$doctor = $patient->doctor ?? Doctor::first();
auth()->login($doctor);

$controller = app(PatientController::class);
$response = $controller->show($patient);

$html = $response->render();
file_put_contents('scratch/rendered_601.html', $html);
echo 'HTML for 601 written! Size: '.strlen($html)."\n";
