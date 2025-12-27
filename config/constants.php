<?php
// Set the session cookie to expire when the browser is closed
ini_set('session.cookie_lifetime', 0);

// Now start the session
session_start();

// Create constants to store non-repeating values
define('SITEURL', 'http://localhost/project/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'stationary');

// Execute query and save data into the database
$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD) or die(mysqli_error($conn)); // Database connection
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn)); // Selecting database
?>
