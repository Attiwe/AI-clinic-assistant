<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Schema;

$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Dropping tables...\n";
Schema::dropIfExists('medical_request_status_history');
Schema::dropIfExists('medical_request_attachments');
Schema::dropIfExists('service_provider_notifications');
echo "Done!\n";
