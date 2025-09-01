<?php
session_start();
include 'conn.php';

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>Reminders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .reminder {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .reminder:last-child {
            border-bottom: none;
        }
        .category {
            font-weight: bold;
        }
        .time {
            font-size: 12px;
            color: #666;
        }
        .message {
            color: #333;
        }
        .done-btn {
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .done-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Reminders</h2>
    <div id="reminders-list">
        <?php
        // Retrieve tasks for categories 'guppy' and 'flowerhorn' to show as reminders
        $remindersQuery = "SELECT * FROM tasks WHERE category IN ('guppy', 'flowerhorn') ORDER BY created_at DESC";
        $remindersResult = $conn->query($remindersQuery);

        if ($remindersResult->num_rows > 0) {
            while ($reminder = $remindersResult->fetch_assoc()) {
                echo "<div class='reminder' data-id='" . $reminder['id_tasks'] . "'>";
                echo "<div>";
                echo "<span class='category'>" . htmlspecialchars($reminder['category']) . "</span>";
                echo "<div class='time'>" . htmlspecialchars($reminder['created_at']) . "</div>";
                echo "<div class='message'>" . htmlspecialchars($reminder['message']) . "</div>";
                echo "</div>";
                echo "<button class='done-btn' onclick='markDone(" . $reminder['id_tasks'] . ")'>Done</button>";
                echo "</div>";
            }
        } else {
            echo "<p>No reminders found.</p>";
        }

        $conn->close();
        ?>
    </div>
</div>

<script>
function markDone(reminderId) {
    // Send AJAX request to mark reminder as done
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "mark_done.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                // Remove the reminder from the list or hide it
                document.querySelector(`.reminder[data-id='${reminderId}']`).style.display = 'none';
            } else {
                console.error("Failed to mark reminder as done.");
            }
        }
    };
    xhr.send("id=" + reminderId);
}
</script>

</body>
</html>

