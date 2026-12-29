<?php
require __DIR__ . "/../db.php";

$roll = trim($_POST["roll_no"] ?? "");
$name = trim($_POST["name"] ?? "");
$course = trim($_POST["course"] ?? "");
$marks = trim($_POST["marks"] ?? "");
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!ctype_digit($roll) || $roll < 1 || $roll > 999999) {
        $error = "Enter a roll number from 1 to 999999.";
    } elseif ($name === "" || $course === "" || mb_strlen($name) > 50 || mb_strlen($course) > 50) {
        $error = "Enter a name and a course of up to 50 letters each.";
    } elseif (!ctype_digit($marks) || $marks > 100) {
        $error = "Enter marks from 0 to 100.";
    } else {
        $conn = connect("college");
        $stmt = mysqli_prepare($conn, "INSERT INTO students (roll_no, name, course, marks) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issi", $roll, $name, $course, $marks);

        try {
            mysqli_stmt_execute($stmt);
            header("Location: students_list.php?done=added");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $error = "Roll number $roll already exists.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Student</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Add Student</h1>

  <?php if ($error !== "") { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } ?>

  <form method="post">
    <label>Roll number
      <input type="text" name="roll_no" value="<?php echo htmlspecialchars($roll); ?>">
    </label>
    <label>Name
      <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    </label>
    <label>Course
      <input type="text" name="course" value="<?php echo htmlspecialchars($course); ?>">
    </label>
    <label>Marks
      <input type="text" name="marks" value="<?php echo htmlspecialchars($marks); ?>">
    </label>
    <button type="submit">Add</button>
  </form>

  <p><a href="students_list.php">Back to the list</a></p>
</body>
</html>
