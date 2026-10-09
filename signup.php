<?php
session_start(); // Start session

// Database Connection
$server = "localhost";
$username = "root";
$password = "";
$dbname = "psignup";

// Create connection
$connect = new mysqli($server, $username, $password, $dbname);

// Check connection
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

// Ensure form submission via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize user input
    $a = trim($_POST["username"]);
    $b = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate input fields (prevent empty fields)
    if (empty($a) || empty($b) || empty($password)) {
        header('Location: login1.html?error=' . urlencode("All fields are required!"));
        exit();
    }

    // Validate email format
    if (!filter_var($b, FILTER_VALIDATE_EMAIL)) {
        header('Location: login1.html?error=' . urlencode("Invalid email format!"));
        exit();
    }

    // Validate username (only letters, numbers, and underscores)
    if (!preg_match("/^[a-zA-Z0-9_]{3,20}$/", $a)) {
        header('Location: login1.html?error=' . urlencode("Username must be 3-20 characters long and contain only letters, numbers, and underscores!"));
        exit();
    }

    // Validate password strength (at least 6 characters, at least one number & one special character)
    if (strlen($password) < 6 || !preg_match('/[0-9]/', $password) || !preg_match('/[\W]/', $password)) {
        header('Location: login1.html?error=' . urlencode("Password must be at least 6 characters long and include a number & a special character!"));
        exit();
    }

    // Hash the password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username already exists
// Changed 'signup' to 'users'
$stmt = $connect->prepare("SELECT username FROM signup WHERE username = ?");
if (!$stmt) {
    die("Prepare failed: " . $connect->error);
}
$stmt->bind_param("s", $a);
$stmt->execute();
$stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        header('Location: login1.html?error=' . urlencode("Username already exists. Choose a different one!"));
        $stmt->close();
        $connect->close();
        exit();
    }
    $stmt->close();

    // Check if email already exists
    $stmt = $connect->prepare("SELECT email FROM signup WHERE email=?");
    $stmt->bind_param("s", $b);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        header('Location: login1.html?error=' . urlencode("Email is already registered. Try logging in!"));
        $stmt->close();
        $connect->close();
        exit();
    }
    $stmt->close();

    // Insert new user into the database
    $stmt = $connect->prepare("INSERT INTO signup (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $a, $b, $hashedPassword);

    if ($stmt->execute()) {
        header('Location: login1.html?success=' . urlencode("Account created successfully! Please log in."));
    } else {
        header('Location: login1.html?error=' . urlencode("Error: " . $connect->error));
    }

    // Close database connections
    $stmt->close();
    $connect->close();
    exit();
}
?>
