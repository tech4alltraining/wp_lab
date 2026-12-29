<?php
$scores = [18, 25, 9, 21];

$total = 0;
foreach ($scores as $score) {
    $total += $score;
}

echo "<p>Total with a loop: $total</p>";
echo "<p>Total with array_sum: " . array_sum($scores) . "</p>";
echo "<p>Highest: " . max($scores) . "</p>";
