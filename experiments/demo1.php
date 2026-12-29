<!-- Write a php program that accepts your name and displays a greeting message. -->
<html>
<head>
    <title>Demo 1</title>
</head>
<body>
<form method="GET">
    <input type="text" name="full_name" placeholder="Enter your name">
    <button type="submit" name="submit_button">Submit</button>
 </form>
 <?php
 if (isset($_GET['submit_button'])) {
     $name = $_GET['full_name']; 
     //$name = ""
    //  Validate the input to ensure it's not empty
    if ($name === "")
    {
        echo "<p>Please enter your name.</p>";
        return;
    }
     echo "<p>Hello, $name</p>";
 }
 ?>

</body>         
</html>  