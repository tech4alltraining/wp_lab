<?php
require __DIR__ . "/../db.php";
$conn = connect("practice");

$result = mysqli_query($conn, "SELECT title, price FROM books ORDER BY title");
$books = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Books</title>
</head>
<body>
  <p>Number of books: <?php echo count($books); ?></p>
  <table border="1">
    <tr><th>Title</th><th>Price</th></tr>
    <?php foreach ($books as $book) { ?>
      <tr>
        <td><?php echo htmlspecialchars($book["title"]); ?></td>
        <td><?php echo $book["price"]; ?></td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
