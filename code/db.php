<?php
// Stop with an exception when a query fails, instead of carrying on.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function connect(string $database): mysqli
{
    $config = require __DIR__ . "/config.php";

    $conn = mysqli_connect(
        $config["host"],
        $config["user"],
        $config["password"],
        $database
    );
    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
}
