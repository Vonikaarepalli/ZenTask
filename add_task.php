<?php
include "config.php";
session_start();

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized access");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task_name = $_POST["task_name"];
    $description = $_POST["description"];
    $due_date = $_POST["due_date"];
    $due_time = $_POST["due_time"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_name, description, due_date, due_time) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $task_name, $description, $due_date, $due_time);

    if ($stmt->execute()) {
        echo "Task added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
