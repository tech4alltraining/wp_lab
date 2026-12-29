<?php
$rates = ["India" => 18, "USA" => 7, "UK" => 20, "UAE" => 5];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $choice = $_POST["country"] ?? "";

    if (array_key_exists($choice, $rates)) {
        setcookie("country", $choice, [
            "expires" => time() + 86400,
            "httponly" => true,
            "samesite" => "Lax",
        ]);
    }

    header("Location: tax.php");
    exit;
}

$country = $_COOKIE["country"] ?? "";
if (!array_key_exists($country, $rates)) {
    $country = "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tax Preference</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Tax Preference</h1>

  <form method="post">
    <label>Country
      <select name="country">
        <?php foreach ($rates as $name => $rate) { ?>
          <option <?php if ($name === $country) { echo "selected"; } ?>><?php echo $name; ?></option>
        <?php } ?>
      </select>
    </label>
    <button type="submit">Remember</button>
  </form>

  <?php if ($country === "") { ?>
    <p>No country chosen yet.</p>
  <?php } else { ?>
    <p class="result">Tax rate for <?php echo "$country: $rates[$country]%"; ?></p>
  <?php } ?>
</body>
</html>
