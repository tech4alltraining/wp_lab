<!DOCTYPE html>
<html>
<head>
    <title>Armstrong Number Check</title>
</head>
<body>
    <form method="post" action="">
    <input type="text" name="num" placeholder="Enter a number"><br><br>
    <button type="submit">Check Armstrong</button>
    </form>
<?php
if (isset($_POST['num'])) {
    $num = $_POST['num'];
    if ($num === "" || !is_numeric($num)) {
    echo "<p>Please enter a valid number.</p>";
    return;
    }

$original = $num;
$sum = 0;
$temp = $num;
echo "<h3>Intermediate Steps:</h3>";
// Extract digits
while ($temp > 0) {
    $digit = $temp % 10;
    $cube = $digit * $digit * $digit;
    echo "Digit: $digit → Cube: $cube<br>";
    $sum += $cube;
    $temp = (int)($temp / 10);
}
echo "<h3>Sum of cubes: $sum</h3>";
// Compare with original
if ($sum == $original) {
    echo "<h3>$original is an Armstrong Number</h3>";
    }  
else {
    echo "<h3>$original is Not an Armstrong Number</h3>";
}
}
?>
</body>
</html>
