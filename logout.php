<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Return to student login
header("Location: student_login.php");
exit;
