<?php
session_start(); // Start the session

$server = "localhost";
$username = "root";
$password = "";
$dbname = "psignup";

// Establish connection
$connect = new mysqli($server, $username, $password, $dbname);

// Check connection
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

// Ensure form is submitted and fields are not empty
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["username"]) && !empty($_POST["password"])) {
    
    // Sanitize input
    $a = trim($_POST["username"]);
    $c = trim($_POST["password"]);

    // Check if user exists
    $query = "SELECT * FROM signup WHERE username=?";
    $stmt = $connect->prepare($query);
    $stmt->bind_param("s", $a);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        
        if (password_verify($c, $row['password'])) {
            // Success - Set session variables
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['loggedin'] = true;
            $_SESSION['success'] = "Login successful!";
            
            // Set session timeout (30 minutes)
            $_SESSION['LAST_ACTIVITY'] = time(); 

            // ✅ Close resources
            $stmt->close();
            $connect->close();

            // Redirect to landing page
            header("Location: landing.html");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password. Try again.";
        }
    } else {
        $_SESSION['error'] = "User not found. Please sign up first.";
    }

    // ✅ Close resources before redirecting
    $stmt->close();
    $connect->close();
} else {
    $_SESSION['error'] = "All fields are required!";
}

// Redirect back to login page with error
header("Location: login1.html?error=" . urlencode($_SESSION['error']));
exit();
?>
