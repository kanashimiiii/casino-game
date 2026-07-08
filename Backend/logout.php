<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to homepage or login page
header("Location: ../Crypto/Public/SporeHub.php"); // Change this if you want to redirect elsewhere
exit;
?>
