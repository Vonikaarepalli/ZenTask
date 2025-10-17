<?php
include "config.php";

date_default_timezone_set("Asia/Kolkata"); // Set your correct timezone

$current_date = date("Y-m-d");
$current_time = date("H:i"); // Format HH:MM

// Fetch tasks that are pending and due at or before the current time
$query = "SELECT * FROM tasks WHERE due_date = ? AND status = 'pending'";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $current_date);
$stmt->execute();
$result = $stmt->get_result();

$alarm_triggered = false;
while ($row = $result->fetch_assoc()) {
    $task_time = strtotime($row['due_time']); // Convert task time to timestamp
    $current_timestamp = strtotime($current_time); // Convert current time to timestamp
    
    if ($task_time <= $current_timestamp) { 
        $alarm_triggered = true;
        break; // Stop checking once we find a due task
    }
}

$stmt->close();
$conn->close();

if ($alarm_triggered) {
    echo "ALARM! You have pending tasks.";
} else {
    echo "No due tasks.";
}
?>
