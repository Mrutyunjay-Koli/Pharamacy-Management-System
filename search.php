<?php
header('Content-Type: application/json');

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'image');

// Check for connection errors
if ($conn->connect_error) {
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit();
}

$searchTerm = $_GET['query'];
$searchTerm = '%' . $searchTerm . '%';

// Prepare the SQL statement to search in the name and description
$sql = "SELECT images, price, name FROM upload WHERE name LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Fetch results and encode as JSON
$results = [];
while ($row = $result->fetch_assoc()) {
    $results[] = $row;
}

echo json_encode($results);

$stmt->close();
$conn->close();
?>
