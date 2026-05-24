<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Doctor;
use App\Models\Patient;

// Update doctor subscription plan (ensure not "basic")
$doctor = Doctor::first();
if ($doctor) {
    $doctor->subscription_plan = 'pro'; // any non-basic plan that enables booking & AI
    $doctor->save();
    echo "Doctor subscription updated to 'pro'.\n";
} else {
    echo "No doctor found.\n";
}

// Update patient phone to match your personal number (ensure correct format)
$targetPhone = '201150629726'; // replace with your actual phone number if different
$patient = Patient::where('doctor_id', $doctor->id)->first();
if ($patient) {
    $patient->phone = $targetPhone;
    $patient->save();
    echo "Patient phone updated to $targetPhone.\n";
} else {
    echo "No patient found for doctor. Creating new patient...\n";
    $patient = Patient::create([
        'doctor_id' => $doctor->id,
        'phone' => $targetPhone,
        'name' => 'Test Patient',
    ]);
    echo "Created patient with ID {$patient->id}.\n";
}
