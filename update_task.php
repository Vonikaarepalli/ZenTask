<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["task_id"])) {
        $task_id = intval($_POST["task_id"]); // Ensure task_id is an integer

        // Delete the task permanently when marked as completed
        $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->bind_param("i", $task_id);

        if ($stmt->execute()) {
            echo "Task deleted successfully.";
        } else {
            echo "Error deleting task: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Invalid request.";
    }
} else {
    echo "Invalid request method.";
}
?>
