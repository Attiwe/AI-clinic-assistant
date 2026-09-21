<?php

use App\Models\Doctor;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$doctor = Doctor::first();
foreach (['password', '12345678', 'admin123', 'admin', 'password123'] as $pwd) {
    if (Hash::check($pwd, $doctor->password)) {
        echo "Password is: $pwd\n";
        exit;
    }
}
echo "Unknown password, let's reset to password\n";
$doctor->password = bcrypt('password');
$doctor->save();
echo "Password set to: password\n";
