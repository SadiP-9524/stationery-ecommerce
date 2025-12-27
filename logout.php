<?php
session_start();
// Destroy all session data
session_destroy();
// Redirect to the home page
header('Location: stationary.php');
exit;
?>
