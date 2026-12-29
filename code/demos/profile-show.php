<?php
session_start();

if (!isset($_SESSION["name"])) {
    header("Location: profile-form.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Stored details</title>
</head>
<body>
  <p>Name: <?php echo htmlspecialchars($_SESSION["name"]); ?></p>
  <p>City: <?php echo htmlspecialchars($_SESSION["city"]); ?></p>
</body>
</html>
