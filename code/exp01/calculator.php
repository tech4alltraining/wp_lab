<?php
// 1. Read the input
$num1 = trim($_GET["num1"] ?? "");
$num2 = trim($_GET["num2"] ?? "");
$op = $_GET["op"] ?? "";

$error = "";
$result = "";

// 2. Check it, then 3. work out the answer
if ($op !== "") {
    if ($num1 === "" || $num2 === "") {
        $error = "Enter both numbers.";
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Only numbers are allowed.";
    } else {
        switch ($op) {
            case "add":
                $result = $num1 + $num2;
                break;
            case "sub":
                $result = $num1 - $num2;
                break;
            case "mul":
                $result = $num1 * $num2;
                break;
            case "div":
                if ($num2 == 0) {
                    $error = "Cannot divide by zero.";
                } else {
                    $result = $num1 / $num2;
                }
                break;
            default:
                $error = "Unknown operation.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Simple Calculator</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Simple Calculator</h1>

  <form method="get">
    <label>First number
      <input type="text" name="num1" value="<?php echo htmlspecialchars($num1); ?>">
    </label>
    <label>Second number
      <input type="text" name="num2" value="<?php echo htmlspecialchars($num2); ?>">
    </label>
    <button name="op" value="add">Add</button>
    <button name="op" value="sub">Subtract</button>
    <button name="op" value="mul">Multiply</button>
    <button name="op" value="div">Divide</button>
  </form>

  <!-- 4. Show the answer -->
  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } elseif ($result !== "") { ?>
    <p class="result">Result: <?php echo $result; ?></p>
  <?php } ?>
</body>
</html>
