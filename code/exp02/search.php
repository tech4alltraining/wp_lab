<?php
$students = ["Anu", "Balaji", "Chetan", "Divya", "Fathima", "Gokul"];
$search = trim($_GET["name"] ?? "");
$places = [];

if ($search !== "") {
    foreach ($students as $index => $student) {
        if (strtolower($student) === strtolower($search)) {
            $places[] = $index;
        }
    }

    if (count($places) === 0) {
        $students[] = $search;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Name Search</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Student Name Search</h1>

  <form method="get">
    <label>Name
      <input type="text" name="name" value="<?php echo htmlspecialchars($search); ?>">
    </label>
    <button type="submit">Search</button>
  </form>

  <?php if ($search !== "" && count($places) > 0) { ?>
    <p class="result">Found at index <?php echo implode(", ", $places); ?>.</p>
  <?php } elseif ($search !== "") { ?>
    <p class="error">Not found. Add to list? The list would become:</p>
    <ol start="0">
      <?php foreach ($students as $student) { ?>
        <li><?php echo htmlspecialchars($student); ?></li>
      <?php } ?>
    </ol>
  <?php } ?>
</body>
</html>
