<?php
$stock = ["Rice" => 10, "Sugar" => 5, "Oil" => 8, "Milk" => 12, "Tea" => 3];
$soldOut = [];

$product = $_POST["product"] ?? "";
$quantity = trim($_POST["quantity"] ?? "");
$error = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!array_key_exists($product, $stock)) {
        $error = "That product is not in the shop.";
    } elseif (!ctype_digit($quantity) || $quantity < 1) {
        $error = "Enter the quantity as a whole number, 1 or more.";
    } elseif ($quantity > $stock[$product]) {
        $error = "Insufficient stock. Only $stock[$product] left.";
    } else {
        $stock[$product] -= $quantity;
        $message = "Sold $quantity of $product.";

        if ($stock[$product] === 0) {
            unset($stock[$product]);
            $soldOut[] = $product;
            $message .= " It is now out of stock.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Inventory</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Inventory</h1>

  <form method="post">
    <label>Product
      <select name="product">
        <?php foreach ($stock as $name => $left) { ?>
          <option><?php echo $name; ?></option>
        <?php } ?>
      </select>
    </label>
    <label>Quantity <input type="text" name="quantity"></label>
    <button type="submit">Buy</button>
  </form>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } elseif ($message !== "") { ?>
    <p class="result"><?php echo $message; ?></p>
  <?php } ?>

  <table>
    <tr><th>Product</th><th>In stock</th></tr>
    <?php foreach ($stock as $name => $left) { ?>
      <tr><td><?php echo $name; ?></td><td><?php echo $left; ?></td></tr>
    <?php } ?>
  </table>

  <?php if (count($soldOut) > 0) { ?>
    <p>Out of stock: <?php echo implode(", ", $soldOut); ?></p>
  <?php } ?>
</body>
</html>
