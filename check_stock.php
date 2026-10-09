<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'image');

// Check for connection errors
if ($conn->connect_error) {
    echo json_encode(['stock' => 0, 'error' => $conn->connect_error]);
    exit();
}

$name = $_GET['name'];
$stmt = $conn->prepare("SELECT stock FROM upload WHERE name = ?");
$stmt->bind_param('s', $name);
$stmt->execute();
$result = $stmt->get_result();
$stock = 0;

if ($row = $result->fetch_assoc()) {
    $stock = (int) $row['stock'];
}

$stmt->close();
$conn->close();

echo json_encode(['stock' => $stock]);
?>
