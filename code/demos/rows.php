<?php
$books = [
    ["title" => "PHP Basics", "price" => 250],
    ["title" => "Learning SQL", "price" => 320],
];
?>
<table border="1">
  <tr><th>Title</th><th>Price</th></tr>
  <?php foreach ($books as $book) { ?>
    <tr>
      <td><?php echo htmlspecialchars($book["title"]); ?></td>
      <td><?php echo $book["price"]; ?></td>
    </tr>
  <?php } ?>
</table>
