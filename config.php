<?php
$host = "localhost";
$user = "root";  // Default MySQL user
$password = "sai@123";  // Default password is empty
$database = "task_manager";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
