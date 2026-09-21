<?php

$html = file_get_contents('scratch/rendered_601.html');

// Find activeModal === 'predictive_risk'
$idx = strpos($html, "activeModal === 'predictive_risk'");
while ($idx !== false) {
    echo "Found at pos $idx:\n";
    echo substr($html, max(0, $idx - 100), 400)."\n---\n";
    $idx = strpos($html, "activeModal === 'predictive_risk'", $idx + 1);
}
