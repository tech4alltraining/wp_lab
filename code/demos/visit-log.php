<?php
$file = __DIR__ . "/data/visits.txt";

if (!is_dir(__DIR__ . "/data")) {
    mkdir(__DIR__ . "/data");
}

file_put_contents($file, date("Y-m-d H:i:s") . "\n", FILE_APPEND | LOCK_EX);

$visits = file($file, FILE_IGNORE_NEW_LINES);
echo "<p>Visits so far: " . count($visits) . "</p>";
echo "<p>Latest: " . end($visits) . "</p>";
