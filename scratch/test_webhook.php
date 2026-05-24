<?php

use Illuminate\Support\Facades\Http;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$apiUrl = rtrim(config('services.evolution.api_url'), '/');
$instance = config('services.evolution.instance');
$apiKey = config('services.evolution.api_key');

$res = Http::withHeaders(['apikey' => $apiKey])->get($apiUrl.'/webhook/find/'.$instance);
echo json_encode($res->json(), JSON_PRETTY_PRINT);
