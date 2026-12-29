<?php
$colours = ["red", "green"];
$colours[] = "blue";

$ages = ["Anu" => 19, "Balaji" => 20];
$ages["Divya"] = 18;

echo "<p>First colour: $colours[0]</p>";
echo "<p>Number of colours: " . count($colours) . "</p>";

foreach ($ages as $name => $age) {
    echo "<p>$name is $age</p>";
}

echo "<pre>";
print_r($ages);
echo "</pre>";
