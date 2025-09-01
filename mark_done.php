<?php
include 'conn.php';

// Check if reminder ID is provided
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Update the reminder to mark it as completed
    $stmt = $conn->prepare("UPDATE reminders SET completed = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "Reminder marked as done.";
    } else {
        echo "Error updating reminder.";
    }
    $stmt->close();
} else {
    echo "No reminder ID provided.";
}

$conn->close();
?>
