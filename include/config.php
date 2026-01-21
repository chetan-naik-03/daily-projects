<?php
// 1. Database connection details
$host = "localhost";
$user = "root";
$password = ""; // keep empty if you did not set one
$database = "product_demo";

// 2. Create connection
$conn = new mysqli($host, $user, $password, $database);

// 3. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>