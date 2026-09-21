<?php

$html = file_get_contents('scratch/rendered_601.html');

preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $html, $matches);

echo 'Total script tags found: '.count($matches[0])."\n";

foreach ($matches[1] as $i => $content) {
    $trimmed = trim($content);
    if (! empty($trimmed)) {
        echo "=== Script #$i ===\n";
        echo substr($trimmed, 0, 300).(strlen($trimmed) > 300 ? '...' : '')."\n";
    }
}
