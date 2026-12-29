<?php
require __DIR__ . "/../db.php";

$types = ["Savings", "Current"];

$accountNo = trim($_POST["account_no"] ?? "");
$name = trim($_POST["customer_name"] ?? "");
$type = $_POST["account_type"] ?? "";
$balance = trim($_POST["balance"] ?? "");
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!ctype_digit($accountNo) || $accountNo < 1 || $accountNo > 999999) {
        $error = "Enter an account number from 1 to 999999.";
    } elseif ($name === "" || mb_strlen($name) > 50) {
        $error = "Enter a name of up to 50 letters.";
    } elseif (!in_array($type, $types, true)) {
        $error = "Choose Savings or Current.";
    } elseif (!is_numeric($balance) || $balance < 0 || $balance > 99999999) {
        $error = "Enter a balance from 0 to 99999999.";
    } else {
        $conn = connect("bank");
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO accounts (account_no, customer_name, account_type, balance) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "isss", $accountNo, $name, $type, $balance);

        try {
            mysqli_stmt_execute($stmt);
            header("Location: accounts_list.php?created=1");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $error = "Account number $accountNo already exists.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create Account</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Create Account</h1>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } ?>

  <form method="post">
    <label>Account number
      <input type="text" name="account_no" value="<?php echo htmlspecialchars($accountNo); ?>">
    </label>
    <label>Customer name
      <input type="text" name="customer_name" value="<?php echo htmlspecialchars($name); ?>">
    </label>
    <label>Account type
      <select name="account_type">
        <?php foreach ($types as $option) { ?>
          <option <?php if ($option === $type) { echo "selected"; } ?>><?php echo $option; ?></option>
        <?php } ?>
      </select>
    </label>
    <label>Balance (₹)
      <input type="text" name="balance" value="<?php echo htmlspecialchars($balance); ?>">
    </label>
    <button type="submit">Create account</button>
  </form>

  <p><a href="accounts_list.php">View all accounts</a></p>
</body>
</html>
