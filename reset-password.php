<?php
// DB connection
$host = 'localhost';
$user = 'root';
$password = 'sai@123';
$database = 'task_manager'; // Change to your DB name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get values from form
$email = $_POST['email'];
$new_password = $_POST['new_password'];

// Validate inputs
if (empty($email) || empty($new_password)) {
  die("Please provide both email and new password.");
}

// Hash new password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update in database
$sql = "UPDATE users SET password = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashed_password, $email);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo "<script>alert('Password updated successfully!'); window.location.href='login.html';</script>";
} else {
  echo "<script>alert('No user found with this email.'); window.location.href='forgot-password.html';</script>";
}

$stmt->close();
$conn->close();
?>
