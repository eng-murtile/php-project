<?php
session_start();

// Store logout message in session before destroying
$_SESSION['logout_message'] = "You have been successfully logged out.";

// Destroy all session data
session_destroy();

// Redirect to login
header('Location: index.php');
exit();
?>