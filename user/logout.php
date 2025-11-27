<?php
// logoutForm.php
session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Redirect the user back to your homepage or dashboard
header("Location: ./dashboard.php");
exit;
?>