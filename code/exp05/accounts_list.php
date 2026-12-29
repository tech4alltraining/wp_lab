<?php
require __DIR__ . "/../db.php";
$conn = connect("bank");

$result = mysqli_query(
    $conn,
    "SELECT account_no, customer_name, account_type, balance FROM accounts ORDER BY account_no"
);
$accounts = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Accounts</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>All Accounts</h1>

  <?php if (isset($_GET["created"])) { ?>
    <p class="result">Account Created Successfully</p>
  <?php } ?>

  <?php if (count($accounts) === 0) { ?>
    <p>No accounts yet.</p>
  <?php } else { ?>
    <table>
      <tr><th>Account no.</th><th>Customer</th><th>Type</th><th>Balance (₹)</th></tr>
      <?php foreach ($accounts as $account) { ?>
        <tr>
          <td><?php echo $account["account_no"]; ?></td>
          <td><?php echo htmlspecialchars($account["customer_name"]); ?></td>
          <td><?php echo $account["account_type"]; ?></td>
          <td><?php echo number_format($account["balance"], 2); ?></td>
        </tr>
      <?php } ?>
    </table>
  <?php } ?>

  <p><a href="create_account.php">Create an account</a></p>
</body>
</html>
