<?php
$temp = trim($_POST["temp"] ?? "");
$error = "";
$status = "";
$advice = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!is_numeric($temp)) {
        $error = "Enter the temperature as a number.";
    } elseif ($temp < -100 || $temp > 60) {
        $error = "Check input.";
    } elseif ($temp < 10) {
        $status = "Cold";
        $advice = "Wear warm clothes.";
    } elseif ($temp <= 25) {
        $status = "Normal";
        $advice = "Enjoy your day.";
    } else {
        $status = "Hot";
        $advice = "Stay hydrated.";
        if ($temp > 40) {
            $advice .= " Heatwave: avoid going out.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Temperature Status</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Temperature Status</h1>

  <form method="post">
    <label>Temperature (°C)
      <input type="text" name="temp" value="<?php echo htmlspecialchars($temp); ?>">
    </label>
    <button type="submit">Check</button>
  </form>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } elseif ($status !== "") { ?>
    <p class="result"><?php echo "$status. $advice"; ?></p>
  <?php } ?>
</body>
</html>
