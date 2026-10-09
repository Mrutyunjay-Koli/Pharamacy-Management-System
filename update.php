<?php

session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: add%20medicine.html");
    exit();
}

$name  = trim($_POST['t6'] ?? '');
$stock = trim($_POST['t7'] ?? '');

if ($name === '' || $stock === '' || !ctype_digit($stock)) {
    header("Location: add%20medicine.html?error=" . urlencode("Please provide a valid medicine name and stock number."));
    exit();
}

$safe_name  = mysqli_real_escape_string($conn, $name);
$safe_stock = (int) $stock;

$check_query = "SELECT id FROM medicines WHERE name = '$safe_name' LIMIT 1";
$check_result = mysqli_query($conn, $check_query);

if (!$check_result || mysqli_num_rows($check_result) === 0) {
    header("Location: add%20medicine.html?error=" . urlencode("No medicine found with that name."));
    mysqli_close($conn);
    exit();
}

$update_query = "UPDATE medicines SET stock = $safe_stock WHERE name = '$safe_name'";

if (mysqli_query($conn, $update_query)) {
    header("Location: add%20medicine.html?updated=1");
} else {
    header("Location: add%20medicine.html?error=" . urlencode("Database error: " . mysqli_error($conn)));
}

mysqli_close($conn);
exit();

?>
