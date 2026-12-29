<?php
session_start();

if (isset($_POST["reset"])) {
    unset($_SESSION["count"]);
    header("Location: counter.php");
    exit;
}

$_SESSION["count"] = ($_SESSION["count"] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Refresh Counter</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Refresh Counter</h1>
  <p class="result">You have visited this page <?php echo $_SESSION["count"]; ?> time(s).</p>

  <form method="post">
    <button name="reset" value="1">Reset counter</button>
  </form>
</body>
</html>
