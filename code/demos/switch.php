<?php
$day = $_GET["day"] ?? "";

switch ($day) {
    case "sat":
    case "sun":
        $message = "Holiday";
        break;
    case "":
        $message = "Add ?day=mon to the address";
        break;
    default:
        $message = "Working day";
}

echo $message;
