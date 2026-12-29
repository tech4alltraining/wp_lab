<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $city = trim($_POST["city"] ?? "");

    if ($name === "" || $city === "") {
        $error = "Fill in both boxes.";
    } else {
        $_SESSION["name"] = $name;
        $_SESSION["city"] = $city;
        header("Location: profile-show.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Your details</title>
</head>
<body>
  <p><?php echo $error; ?></p>
  <form method="post">
    <label>Name <input type="text" name="name"></label>
    <label>City <input type="text" name="city"></label>
    <button type="submit">Save</button>
  </form>
</body>
</html>
