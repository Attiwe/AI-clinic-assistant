<?php

$lines = file('resources/views/patients/show.blade.php');

foreach ($lines as $num => $line) {
    if (str_contains($line, "activeTab === '") || str_contains($line, 'activeModal !==') || str_contains($line, '🪟 4. LEVEL 2')) {
        echo ($num + 1).': '.trim($line)."\n";
    }
}
