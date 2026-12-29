<?php
$path = __DIR__ . "/data/users.txt";
$users = [];

if (file_exists($path)) {
    $file = fopen($path, "r");
    while (($row = fgetcsv($file, escape: "")) !== false) {
        $users[] = $row;
    }
    fclose($file);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Saved Users</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Saved Users</h1>

  <?php if (isset($_GET["saved"])) { ?>
    <p class="result">Data Saved Successfully</p>
  <?php } ?>

  <?php if (count($users) === 0) { ?>
    <p>No users saved yet.</p>
  <?php } else { ?>
    <table>
      <tr><th>Name</th><th>Email</th><th>Age</th></tr>
      <?php foreach ($users as [$name, $email, $age]) { ?>
        <tr>
          <td><?php echo htmlspecialchars($name); ?></td>
          <td><?php echo htmlspecialchars($email); ?></td>
          <td><?php echo htmlspecialchars($age); ?></td>
        </tr>
      <?php } ?>
    </table>
  <?php } ?>

  <p><a href="save_user.php">Add another user</a></p>
</body>
</html>
