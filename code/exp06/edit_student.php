<?php
require __DIR__ . "/../db.php";
$conn = connect("college");

// 1. Load the student named in the address
$roll = $_GET["roll_no"] ?? "";
$student = null;

if (ctype_digit($roll)) {
    $stmt = mysqli_prepare($conn, "SELECT roll_no, name, course, marks FROM students WHERE roll_no = ?");
    mysqli_stmt_bind_param($stmt, "i", $roll);
    mysqli_stmt_execute($stmt);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
$error = "";

// 2. Save the changes
if ($student && $_SERVER["REQUEST_METHOD"] === "POST") {
    $student["name"] = trim($_POST["name"] ?? "");
    $student["course"] = trim($_POST["course"] ?? "");
    $student["marks"] = trim($_POST["marks"] ?? "");

    if ($student["name"] === "" || $student["course"] === ""
        || mb_strlen($student["name"]) > 50 || mb_strlen($student["course"]) > 50) {
        $error = "Enter a name and a course of up to 50 letters each.";
    } elseif (!ctype_digit($student["marks"]) || $student["marks"] > 100) {
        $error = "Enter marks from 0 to 100.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE students SET name = ?, course = ?, marks = ? WHERE roll_no = ?");
        mysqli_stmt_bind_param(
            $stmt,
            "ssii",
            $student["name"],
            $student["course"],
            $student["marks"],
            $student["roll_no"]
        );
        mysqli_stmt_execute($stmt);
        header("Location: students_list.php?done=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Edit Student</h1>

  <?php if (!$student) { ?>
    <p class="error">No student has that roll number.</p>
  <?php } else { ?>
    <?php if ($error !== "") { ?>
      <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <p>Roll number: <?php echo $student["roll_no"]; ?></p>
    <form method="post">
      <label>Name
        <input type="text" name="name" value="<?php echo htmlspecialchars($student["name"]); ?>">
      </label>
      <label>Course
        <input type="text" name="course" value="<?php echo htmlspecialchars($student["course"]); ?>">
      </label>
      <label>Marks
        <input type="text" name="marks" value="<?php echo htmlspecialchars($student["marks"]); ?>">
      </label>
      <button type="submit">Update</button>
    </form>
  <?php } ?>

  <p><a href="students_list.php">Back to the list</a></p>
</body>
</html>
