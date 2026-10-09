<?php
// Collect form data
$a = $_POST["name"];
$b = $_POST["email"];
$c = $_POST["feedback"];

// Connect to the database
$server = "localhost";
$username = "root";
$password = "";
$dbname = "feedback";

$connect = mysqli_connect($server, $username, $password, $dbname);

// Check the connection
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

// Escaping the input to prevent SQL injection
$a = mysqli_real_escape_string($connect, $a);
$b = mysqli_real_escape_string($connect, $b);
$c = mysqli_real_escape_string($connect, $c);

// SQL query to insert data
$sql = "INSERT INTO review (name, email, feedback) VALUES ('$a', '$b', '$c')";

// Execute the query and check for errors
if (mysqli_query($connect, $sql)) {
    // Success, redirect to landing page
    header('Location: landing.html');
     exit();
} else {
    // Query failed, display the error message
    echo "Error: " . $sql . "<br>" . mysqli_error($connect);
}

// Close the connection
mysqli_close($connect);
?>
