<?php
$number = 247;

$last = $number % 10;
$rest = intdiv($number, 10);

echo "Last digit: $last. Rest: $rest.";
