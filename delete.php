<?php
$name = $_POST['t3']; // Fetching the name from the form

$server = "localhost";
$username = "root";
$password = "";
$dbname = "image";

// Establish a connection
$connect = mysqli_connect($server, $username, $password, $dbname);

if (!$connect) {
    echo "Connection failed";
}

// Use a prepared statement to avoid SQL injection
$stmt = $connect->prepare("DELETE FROM upload WHERE name = ?");
$stmt->bind_param("s", $name);

// Execute the query
if ($stmt->execute()) {
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . $connect->error;
}

// Close the statement and connection
$stmt->close();
mysqli_close($connect);

// Redirect to another page
header('Location: add medicine.html');
exit();
?>
