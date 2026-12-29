<?php
$sales = [
    "Jan" => 12000, "Feb" => 15000, "Mar" => 9800, "Apr" => 22000,
    "May" => 17500, "Jun" => 16000, "Jul" => 25000, "Aug" => 24000,
    "Sep" => 18000, "Oct" => 14000, "Nov" => 10000, "Dec" => 19000,
];

$error = "";
foreach ($sales as $month => $amount) {
    if (!is_numeric($amount) || $amount < 0) {
        $error = "The amount for $month is not valid.";
    }
}

if ($error === "") {
    $total = array_sum($sales);
    $average = $total / count($sales);
    $best = array_keys($sales, max($sales));
    $worst = array_keys($sales, min($sales));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Yearly Sales</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Yearly Sales</h1>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } else { ?>
    <table>
      <tr><th>Month</th><th>Sales (₹)</th></tr>
      <?php foreach ($sales as $month => $amount) { ?>
        <tr><td><?php echo $month; ?></td><td><?php echo number_format($amount); ?></td></tr>
      <?php } ?>
    </table>
    <div class="result">
      <p>Total: ₹<?php echo number_format($total); ?></p>
      <p>Average: ₹<?php echo number_format($average, 2); ?></p>
      <p>Highest: ₹<?php echo number_format(max($sales)) . " in " . implode(", ", $best); ?></p>
      <p>Lowest: ₹<?php echo number_format(min($sales)) . " in " . implode(", ", $worst); ?></p>
    </div>
  <?php } ?>
</body>
</html>
