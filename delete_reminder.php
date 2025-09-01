<?php
session_start();
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $reminderId = $_POST['id'];

    // Prepare and execute SQL to delete the reminder
    $stmt = $conn->prepare("DELETE FROM reminders WHERE id = ?");
    $stmt->bind_param("i", $reminderId);

    if ($stmt->execute()) {
        // Delete successful
        echo json_encode(array("status" => "success"));
    } else {
        // Delete failed
        echo json_encode(array("status" => "error", "message" => "Failed to delete reminder."));
    }

    $stmt->close();
} else {
    // Invalid request
    echo json_encode(array("status" => "error", "message" => "Invalid request."));
}

$conn->close();
?>
