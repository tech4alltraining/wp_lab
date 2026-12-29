<?php
$file = __DIR__ . "/not-here.txt";

if (file_exists($file)) {
    echo file_get_contents($file);
} else {
    echo "The file does not exist yet.";
}
