<?php
$visitors = ["Mon" => 40, "Tue" => 75, "Wed" => 60, "Thu" => 75];
$highest = max($visitors);

echo "<p>array_search: " . array_search($highest, $visitors) . "</p>";
echo "<p>array_keys: " . implode(", ", array_keys($visitors, $highest)) . "</p>";
