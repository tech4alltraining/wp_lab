<?php
require __DIR__ . "/../db.php";
$conn = connect("college");

$messages = [
    "added" => "Record Added Successfully",
    "updated" => "Record Updated Successfully",
    "deleted" => "Record Deleted Successfully",
];
$message = $messages[$_GET["done"] ?? ""] ?? "";

$result = mysqli_query($conn, "SELECT roll_no, name, course, marks FROM students ORDER BY roll_no");
$students = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Students</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h1>Students</h1>

  <?php if ($message !== "") { ?>
    <p class="result"><?php echo $message; ?></p>
  <?php } ?>

  <table>
    <tr><th>Roll no.</th><th>Name</th><th>Course</th><th>Marks</th><th>Action</th></tr>
    <?php foreach ($students as $student) { ?>
      <tr>
        <td><?php echo $student["roll_no"]; ?></td>
        <td><?php echo htmlspecialchars($student["name"]); ?></td>
        <td><?php echo htmlspecialchars($student["course"]); ?></td>
        <td><?php echo $student["marks"]; ?></td>
        <td>
          <a href="edit_student.php?roll_no=<?php echo $student["roll_no"]; ?>">Edit</a>
          <form method="post" action="delete_student.php" onsubmit="return confirm('Delete this student?')">
            <button name="roll_no" value="<?php echo $student["roll_no"]; ?>">Delete</button>
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>

  <p><a href="add_student.php">Add a student</a></p>
</body>
</html>
