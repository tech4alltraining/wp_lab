<?php
$name = trim($_GET["full_name"] ?? "");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Greeting</title>
</head>
<body>
  <form method="get">
    <label>Your name <input type="text" name="full_name"></label>
    <button type="submit">Greet me</button>
  </form>

  <?php if ($name !== "") { ?>
    <p>Hello, <?php echo htmlspecialchars($name); ?></p>
  <?php } ?>
</body>
</html>
