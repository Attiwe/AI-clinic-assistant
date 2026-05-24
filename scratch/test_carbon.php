<?php

require 'vendor/autoload.php';

use Carbon\Carbon;

$labels = [];
for ($i = 5; $i >= 0; $i--) {
    $labels[] = Carbon::now()->subMonths($i)->translatedFormat('M Y');
}
print_r($labels);
