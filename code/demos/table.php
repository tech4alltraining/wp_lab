<?php
$number = 7;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Multiplication table</title>
</head>
<body>
  <?php for ($i = 1; $i <= 10; $i++) { ?>
    <p><?php echo "$number x $i = " . $number * $i; ?></p>
  <?php } ?>
</body>
</html>
