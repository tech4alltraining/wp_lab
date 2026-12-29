<?php
$books = [
    "A10" => ["title" => "PHP Basics", "price" => 250],
    "B12" => ["title" => "Learning SQL", "price" => 320],
];

foreach (["B12", "Z99"] as $code) {
    if (isset($books[$code])) {
        echo "<p>$code costs " . $books[$code]["price"] . "</p>";
    } else {
        echo "<p>$code is not in the list</p>";
    }
}
