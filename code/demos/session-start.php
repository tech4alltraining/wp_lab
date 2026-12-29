<?php
session_start();

if (!isset($_SESSION["arrived"])) {
    $_SESSION["arrived"] = date("H:i:s");
}

echo "You arrived at " . $_SESSION["arrived"] . ". It is now " . date("H:i:s") . ".";
