<?php
$students = [
    101 => ["name" => "Anu", "course" => "Computer Engineering", "marks" => 82],
    102 => ["name" => "Balaji", "course" => "Computer Engineering", "marks" => 67],
    103 => ["name" => "Divya", "course" => "Cyber Forensics", "marks" => 35],
];

$roll = trim($_GET["roll"] ?? "");
$student = null;

if ($roll !== "" && isset($students[$roll])) {
    $student = $students[$roll];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Result Lookup</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Result Lookup</h1>

  <form method="get">
    <label>Roll number
      <input type="text" name="roll" value="<?php echo htmlspecialchars($roll); ?>">
    </label>
    <button type="submit">Show result</button>
  </form>

  <?php if ($student !== null) { ?>
    <table>
      <tr><th>Name</th><td><?php echo htmlspecialchars($student["name"]); ?></td></tr>
      <tr><th>Course</th><td><?php echo htmlspecialchars($student["course"]); ?></td></tr>
      <tr><th>Marks</th><td><?php echo $student["marks"]; ?></td></tr>
      <tr><th>Result</th><td><?php echo $student["marks"] >= 40 ? "Pass" : "Fail"; ?></td></tr>
    </table>
  <?php } elseif ($roll !== "") { ?>
    <p class="error">No student has that roll number.</p>
  <?php } ?>
</body>
</html>
