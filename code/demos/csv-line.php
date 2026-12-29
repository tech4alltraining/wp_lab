<?php
$row = ["Anu, K", "anu@example.com", "19"];

$file = fopen("php://memory", "w+");
fputcsv($file, $row, escape: "");
rewind($file);
echo "<p>Stored line: " . htmlspecialchars(fgets($file)) . "</p>";

rewind($file);
$back = fgetcsv($file, escape: "");
echo "<p>Name read back: " . htmlspecialchars($back[0]) . "</p>";
