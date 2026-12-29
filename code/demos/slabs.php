<?php
foreach ([50, 51, 150, 250, 300] as $units) {
    if ($units <= 50) {
        $slab = 1;
    } elseif ($units <= 150) {
        $slab = 2;
    } elseif ($units <= 250) {
        $slab = 3;
    } else {
        $slab = 4;
    }
    echo "<p>$units units: slab $slab</p>";
}
