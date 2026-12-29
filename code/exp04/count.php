<?php
$path = __DIR__ . "/data/sample.txt";
$error = "";

if (!file_exists($path)) {
    $error = "sample.txt was not found.";
} else {
    $text = file_get_contents($path);

    $characters = mb_strlen($text);
    $words = count(preg_split("/\s+/u", $text, -1, PREG_SPLIT_NO_EMPTY));
    $lines = count(file($path));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>File Counter</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>File Counter</h1>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } else { ?>
    <pre><?php echo htmlspecialchars($text); ?></pre>
    <table>
      <tr><th>Characters</th><td><?php echo $characters; ?></td></tr>
      <tr><th>Words</th><td><?php echo $words; ?></td></tr>
      <tr><th>Lines</th><td><?php echo $lines; ?></td></tr>
    </table>
  <?php } ?>
</body>
</html>
