<?php
$num = trim($_POST["num"] ?? "");
$error = "";
$steps = "";
$answer = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!ctype_digit($num) || $num < 100 || $num > 999) {
        $error = "Enter a three-digit whole number.";
    } else {
        $sum = 0;
        $rest = (int) $num;

        while ($rest > 0) {
            $digit = $rest % 10;
            $cube = $digit * $digit * $digit;
            $sum += $cube;
            $steps .= "<li>Digit $digit, cube $cube</li>";
            $rest = intdiv($rest, 10);
        }

        if ($sum === (int) $num) {
            $answer = "Sum of cubes is $sum. $num is an Armstrong number.";
        } else {
            $answer = "Sum of cubes is $sum. $num is not an Armstrong number.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Armstrong Number</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Armstrong Number</h1>

  <form method="post">
    <label>Three-digit number
      <input type="text" name="num" value="<?php echo htmlspecialchars($num); ?>">
    </label>
    <button type="submit">Check</button>
  </form>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } elseif ($answer !== "") { ?>
    <ol><?php echo $steps; ?></ol>
    <p class="result"><?php echo $answer; ?></p>
  <?php } ?>
</body>
</html>
