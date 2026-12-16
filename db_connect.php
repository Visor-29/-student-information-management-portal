
<?php
// Database connection settings
$host = "localhost";
$username = "root";
$password = "";
$database = "cs_department_portal";

// Establish connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>
