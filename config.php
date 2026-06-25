<?php
// Database connection settings
$host     = "localhost";
$user     = "root";
$pass     = "";          // default XAMPP password is empty
$database = "inventory_system";

// Create connection using MySQLi
$conn = new mysqli($host, $user, $pass, $database);

// Stop if connection fails
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>