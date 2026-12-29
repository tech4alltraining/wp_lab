<?php
$tests = ["", "0", "12", "-3", "4.5", "1e3", "12abc"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Number checks</title>
</head>
<body>
  <table border="1">
    <tr><th>Input</th><th>empty()</th><th>is_numeric()</th><th>ctype_digit()</th></tr>
    <?php foreach ($tests as $text) { ?>
      <tr>
        <td>"<?php echo $text; ?>"</td>
        <td><?php echo empty($text) ? "yes" : "no"; ?></td>
        <td><?php echo is_numeric($text) ? "yes" : "no"; ?></td>
        <td><?php echo ctype_digit($text) ? "yes" : "no"; ?></td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
