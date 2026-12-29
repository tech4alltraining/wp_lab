<?php
$path = __DIR__ . "/data/users.txt";

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$age = trim($_POST["age"] ?? "");
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($name === "") {
        $error = "Enter a name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (!ctype_digit($age) || $age < 1 || $age > 120) {
        $error = "Enter an age from 1 to 120.";
    } else {
        $file = fopen($path, "a");

        if ($file === false) {
            $error = "Could not open the data file.";
        } else {
            flock($file, LOCK_EX);
            fputcsv($file, [$name, $email, $age], escape: "");
            fclose($file);
            header("Location: view_users.php?saved=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add User</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Add User</h1>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } ?>

  <form method="post">
    <label>Name
      <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    </label>
    <label>Email
      <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
    </label>
    <label>Age
      <input type="text" name="age" value="<?php echo htmlspecialchars($age); ?>">
    </label>
    <button type="submit">Save</button>
  </form>

  <p><a href="view_users.php">View saved users</a></p>
</body>
</html>
