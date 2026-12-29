<?php
$name = "Anu";
$marks = 72;

if ($marks >= 40) {
    $status = "Pass";
} else {
    $status = "Fail";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Marks</title>
</head>
<body>
  <p><?php echo "$name scored $marks: $status"; ?></p>
</body>
</html>
