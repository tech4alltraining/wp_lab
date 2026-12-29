<?php
foreach ([9.9, 10, 25, 25.5] as $temp) {
    if ($temp < 10) {
        $status = "Cold";
    } elseif ($temp <= 25) {
        $status = "Normal";
    } else {
        $status = "Hot";
    }
    echo "<p>$temp: $status</p>";
}
