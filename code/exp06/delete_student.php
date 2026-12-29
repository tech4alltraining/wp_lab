<?php
require __DIR__ . "/../db.php";

$roll = $_POST["roll_no"] ?? "";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !ctype_digit($roll)) {
    header("Location: students_list.php");
    exit;
}

$conn = connect("college");
$stmt = mysqli_prepare($conn, "DELETE FROM students WHERE roll_no = ?");
mysqli_stmt_bind_param($stmt, "i", $roll);
mysqli_stmt_execute($stmt);

$deleted = mysqli_stmt_affected_rows($stmt) > 0;
header("Location: students_list.php" . ($deleted ? "?done=deleted" : ""));
exit;
