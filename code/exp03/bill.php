<?php
$units = trim($_POST["units"] ?? "");
$error = "";
$bill = 0;
$done = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!is_numeric($units) || $units < 0) {
        $error = "Enter the units as a number, 0 or more.";
    } else {
        if ($units <= 50) {
            $bill = $units * 3.50;
        } elseif ($units <= 150) {
            $bill = 50 * 3.50 + ($units - 50) * 4.00;
        } elseif ($units <= 250) {
            $bill = 50 * 3.50 + 100 * 4.00 + ($units - 150) * 5.20;
        } else {
            $bill = 50 * 3.50 + 100 * 4.00 + 100 * 5.20 + ($units - 250) * 6.50;
        }
        $done = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Electricity Bill</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Electricity Bill</h1>

  <form method="post">
    <label>Units used
      <input type="text" name="units" value="<?php echo htmlspecialchars($units); ?>">
    </label>
    <button type="submit">Calculate</button>
  </form>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } elseif ($done) { ?>
    <p class="result">Total bill: ₹<?php echo number_format($bill, 2); ?></p>
  <?php } ?>
</body>
</html>
