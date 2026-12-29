<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>GET and POST</title>
</head>
<body>
  <form method="get">
    <label>City <input type="text" name="city"></label>
    <button type="submit">Send with GET</button>
  </form>

  <form method="post">
    <label>City <input type="text" name="city"></label>
    <button type="submit">Send with POST</button>
  </form>

  <p>Method: <?php echo $_SERVER["REQUEST_METHOD"]; ?></p>
  <pre>$_GET:  <?php echo htmlspecialchars(print_r($_GET, true)); ?></pre>
  <pre>$_POST: <?php echo htmlspecialchars(print_r($_POST, true)); ?></pre>
</body>
</html>
