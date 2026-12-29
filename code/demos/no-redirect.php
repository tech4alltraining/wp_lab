<?php
session_start();

if (isset($_POST["buy"])) {
    $_SESSION["orders"] = ($_SESSION["orders"] ?? 0) + 1;
}
?>
<form method="post">
  <button name="buy" value="1">Buy</button>
</form>
<p>Orders placed: <?php echo $_SESSION["orders"] ?? 0; ?></p>
