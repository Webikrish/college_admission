<?php
// db_connection.php

$host = 'localhost';
$username = 'root'; // Change as per your setup
$password = ''; // Change as per your setup
$database = 'krish_college';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>