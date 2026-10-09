<?php

/*
|--------------------------------------------------------------------------
| ONE-TIME SETUP — RUN THIS ONCE, THEN DELETE THIS FILE
|--------------------------------------------------------------------------
| Creates the admin account with a properly hashed password.
| Change $username / $password below before running if you like.
|
| After you visit this file once in your browser and see the
| success message, DELETE create_admin.php from your server —
| leaving it up would let anyone reset the admin password.
*/

require_once "db.php";

$username = "sania";
$password = "mayuri"; // change this if you'd like a different password

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$safe_username = mysqli_real_escape_string($conn, $username);
$safe_hash     = mysqli_real_escape_string($conn, $password_hash);

$query = "
    INSERT INTO admins (username, password_hash)
    VALUES ('$safe_username', '$safe_hash')
    ON DUPLICATE KEY UPDATE password_hash = '$safe_hash'
";

if (mysqli_query($conn, $query)) {
    echo "Admin account created/updated successfully for username: " . htmlspecialchars($username) . "<br>";
    echo "<strong>Delete this file (create_admin.php) now.</strong>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>
