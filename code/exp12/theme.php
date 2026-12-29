<?php
session_start();

$themes = ["red" => "#f8d7da", "blue" => "#cfe2ff", "green" => "#d1e7dd"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $choice = $_POST["theme"] ?? "";

    if ($choice === "reset") {
        unset($_SESSION["theme"]);
    } elseif (array_key_exists($choice, $themes)) {
        $_SESSION["theme"] = $choice;
    }

    header("Location: theme.php");
    exit;
}

$theme = $_SESSION["theme"] ?? "none";
$background = $themes[$theme] ?? "white";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Theme Selector</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body style="background-color: <?php echo $background; ?>">
  <h1>Theme Selector</h1>
  <p>Current theme: <?php echo $theme; ?></p>

  <form method="post">
    <?php foreach ($themes as $name => $colour) { ?>
      <button name="theme" value="<?php echo $name; ?>"><?php echo ucfirst($name); ?></button>
    <?php } ?>
    <button name="theme" value="reset">Reset</button>
  </form>
</body>
</html>
