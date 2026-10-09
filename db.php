<?php

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
| Single connection ($conn) for the consolidated "pharmacy" database
| defined in schema.sql. Replaces the old 5-database setup
| (psignup, image, psignin, contact, feedback).
|
| Update the credentials below to match your local MySQL setup.
| Defaults shown are the standard XAMPP/WAMP fresh-install values.
*/

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pharmacy";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>