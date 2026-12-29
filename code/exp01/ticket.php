<?php
$age = trim($_POST["age"] ?? "");
$hour = trim($_POST["hour"] ?? "");
$error = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!ctype_digit($age) || !ctype_digit($hour)) {
        $error = "Enter age and hour as whole numbers.";
    } elseif ($age > 120 || $hour > 23) {
        $error = "Age must be 0 to 120 and hour 0 to 23.";
    } else {
        $price = 200;

        if ($age <= 12) {
            $price = $price * 0.5;
            $message = "Child fare.";
        } elseif ($age >= 60) {
            $price = $price * 0.7;
            $message = "Senior fare.";
        } else {
            $message = "Full fare.";
        }

        if ($hour < 17) {
            $price = $price * 0.9;
            $message .= " Matinee discount applied.";
        }

        $message = "Ticket price: ₹" . number_format($price, 2) . ". " . $message;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Movie Ticket Price</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Movie Ticket Price</h1>

  <form method="post">
    <label>Age
      <input type="text" name="age" value="<?php echo htmlspecialchars($age); ?>">
    </label>
    <label>Show hour (0 to 23)
      <input type="text" name="hour" value="<?php echo htmlspecialchars($hour); ?>">
    </label>
    <button type="submit">Check price</button>
  </form>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } elseif ($message !== "") { ?>
    <p class="result"><?php echo $message; ?></p>
  <?php } ?>
</body>
</html>
