<?php
$welcome = [
    "English" => "Welcome!",
    "Malayalam" => "സ്വാഗതം!",
    "Hindi" => "स्वागत है!",
    "Tamil" => "வரவேற்கிறோம்!",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $choice = $_POST["language"] ?? "";

    if (array_key_exists($choice, $welcome)) {
        setcookie("language", $choice, [
            "expires" => time() + 86400,
            "httponly" => true,
            "samesite" => "Lax",
        ]);
    }

    header("Location: language.php");
    exit;
}

$language = $_COOKIE["language"] ?? "English";
if (!array_key_exists($language, $welcome)) {
    $language = "English";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Language Preference</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1><?php echo $welcome[$language]; ?></h1>

  <form method="post">
    <?php foreach ($welcome as $name => $text) { ?>
      <button name="language" value="<?php echo $name; ?>"><?php echo $name; ?></button>
    <?php } ?>
  </form>
</body>
</html>
