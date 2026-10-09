<?php
header('Content-Type: application/json');

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$database = "image"; // Make sure to update this with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}

// SQL query to fetch the required data (price and stock)
$sql = "SELECT price, stock FROM upload";  // Update with your actual table name
$result = $conn->query($sql);

// Prepare data array
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;  // Store fetched data into the array
}

$conn->close();

// Return data as JSON
echo json_encode($data);
?>
