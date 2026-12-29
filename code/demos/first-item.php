<?php
$colours = ["red", "green", "blue"];
$place = array_search("red", $colours);

if ($place) {
    echo "<p>First test: found at $place</p>";
} else {
    echo "<p>First test: not found</p>";
}

if ($place !== false) {
    echo "<p>Second test: found at $place</p>";
}
