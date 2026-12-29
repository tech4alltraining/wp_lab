<?php
$items = ["Rice", "Sugar", "Oil", "Milk", "Tea"];
$prices = [45, 50, 120, 30, 150];

$error = "";
$total = 0;
$top = 0;

if (count($items) === 0 || count($items) !== count($prices)) {
    $error = "The two lists must be filled and equally long.";
} else {
    for ($i = 0; $i < count($items); $i++) {
        $total += $prices[$i];
        if ($prices[$i] > $prices[$top]) {
            $top = $i;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Grocery Price List</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Grocery Price List</h1>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } else { ?>
    <table>
      <tr><th>Item</th><th>Price (₹)</th></tr>
      <?php for ($i = 0; $i < count($items); $i++) { ?>
        <tr>
          <td><?php echo $items[$i]; ?></td>
          <td><?php echo $prices[$i]; ?></td>
        </tr>
      <?php } ?>
    </table>
    <p>One of each costs ₹<?php echo $total; ?>.</p>
    <p class="result">Most expensive: <?php echo "$items[$top] (₹$prices[$top])"; ?></p>
  <?php } ?>
</body>
</html>
