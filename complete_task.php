<?php
include 'conn.php';

if (isset($_POST['task_id'])) {
    $task_id = $_POST['task_id'];
    
    // Simple update query using only the completed column
    $stmt = $conn->prepare("UPDATE tasks SET completed = 1 WHERE task_id = ?");
    $stmt->bind_param("i", $task_id);
    
    if ($stmt->execute()) {
        // Success
        header("Location: view_reminders.php");
        exit();
    } else {
        // Error
        echo "Error updating task: " . $conn->error;
    }
    
    $stmt->close();
} else {
    echo "No task ID provided";
}

$conn->close();
?>
