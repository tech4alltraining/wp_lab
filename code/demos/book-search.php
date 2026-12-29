<?php
require __DIR__ . "/../db.php";
$conn = connect("practice");

$title = trim($_GET["title"] ?? "");

$stmt = mysqli_prepare($conn, "SELECT title, price FROM books WHERE title = ?");
mysqli_stmt_bind_param($stmt, "s", $title);
mysqli_stmt_execute($stmt);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book search</title>
</head>
<body>
  <form method="get">
    <label>Title <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>"></label>
    <button type="submit">Search</button>
  </form>

  <?php if ($book) { ?>
    <p><?php echo htmlspecialchars($book["title"]) . " costs ₹" . $book["price"]; ?></p>
  <?php } elseif ($title !== "") { ?>
    <p>No book has that title.</p>
  <?php } ?>
</body>
</html>
