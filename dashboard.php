<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task_name = $_POST["task_name"];
    $description = $_POST["description"];
    $due_date = $_POST["due_date"];
    $due_time = $_POST["due_time"];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_name, description, due_date, due_time, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("issss", $user_id, $task_name, $description, $due_date, $due_time);
    $stmt->execute();
    $stmt->close();
}

// Fetch tasks
$result = $conn->query("SELECT * FROM tasks WHERE user_id = $user_id ORDER BY due_date, due_time");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Dashboard</title>
    <style>
       /* ==== RESET ==== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body {
  height: 100%;
  font-family: 'Segoe UI', sans-serif;
}

/* ==== BACKGROUND GRADIENT ==== */
body {
  background: linear-gradient(135deg, #f43f5e, #ec4899, #fbcfe8);
  background-size: 200% 200%;
  animation: gradientShift 10s ease infinite;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 40px 20px;
}

/* ==== ANIMATION ==== */
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ==== CONTAINER ==== */
.container {
  background-color: rgba(255, 255, 255, 0.96);
  border: 1px solid #fbcfe8;
  border-radius: 14px;
  padding: 35px 30px;
  max-width: 600px;
  width: 100%;
  box-shadow: 0 10px 25px rgba(244, 63, 94, 0.25);
  animation: fadeIn 0.5s ease-in-out;
}

/* ==== TITLES ==== */
h2, h3 {
  color: #ec4899;
  text-align: center;
  margin-bottom: 20px;
}

/* ==== FORM STYLING ==== */
.task-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
  margin-bottom: 30px;
}

.task-form input,
.task-form textarea {
  padding: 12px 15px;
  font-size: 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
  background-color: #fefefe;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.task-form input:focus,
.task-form textarea:focus {
  border-color: #ec4899;
  box-shadow: 0 0 6px rgba(236, 72, 153, 0.4);
  outline: none;
}

.task-form button {
  padding: 12px;
  background-color: #ec4899;
  color: white;
  font-size: 16px;
  font-weight: bold;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s, transform 0.2s ease;
}

.task-form button:hover {
  background-color: #c02673;
  transform: scale(1.05);
}

/* ==== TASK LIST ==== */
.task-list {
  margin-top: 20px;
}

.task-item {
  background-color: #fff1f2;
  border: 1px solid #fbcfe8;
  border-left: 4px solid #ec4899;
  padding: 12px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
  transition: background 0.3s;
}

.task-item:hover {
  background-color: #ffe4e6;
}

.task-item input[type="checkbox"] {
  transform: scale(1.3);
  accent-color: #ec4899;
}

/* ==== RESPONSIVE ==== */
@media (max-width: 600px) {
  .container {
    padding: 25px 20px;
  }

  h2, h3 {
    font-size: 20px;
  }

  button {
    font-size: 15px;
  }
}

    </style>
</head>
<body>

    <div class="container">
        <h2>Task Manager</h2>

        <!-- Task Addition Form -->
        <form method="POST" class="task-form">
            <input type="text" name="task_name" placeholder="Task Name" required>
            <textarea name="description" placeholder="Task Description" required></textarea>
            <input type="date" name="due_date" required>
            <input type="time" name="due_time" required>
            <button type="submit">Add Task</button>
        </form>

        <h3>Your Tasks</h3>

        <div class="task-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="task-item" id="task-<?= $row['id']; ?>">
                    <input type="checkbox" class="task-checkbox" data-id="<?= $row['id']; ?>">
                    <span>
                        <strong><?= htmlspecialchars($row['task_name']); ?></strong> - <?= $row['due_date']; ?> at <?= $row['due_time']; ?>
                    </span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".task-checkbox").forEach(box => {
                box.addEventListener("change", function () {
                    let taskId = this.getAttribute("data-id");
                    let taskItem = document.getElementById("task-" + taskId);

                    if (this.checked) {
                        fetch("update_task.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: "task_id=" + taskId
                        })
                        .then(response => response.text())
                        .then(data => {
                            console.log(data); // Debugging
                            taskItem.remove(); // Remove task from UI
                        }).catch(error => console.error("Error:", error));
                    }
                });
            });

            function checkTaskAlarm() {
                fetch("alarm_check.php")
                .then(response => response.text())
                .then(data => {
                    if (data.includes("ALARM!")) {
                        let alarm = new Audio("alarm.mp3");
                        alarm.play().catch(error => {
                            console.log("Audio playback blocked by browser:", error);
                        });
                    }
                });
            }

            // Check for alarms every 30 seconds
            setInterval(checkTaskAlarm, 30000);

            // Check for alarms immediately when the page loads
            checkTaskAlarm();
        });
    </script>

</body>
</html>
