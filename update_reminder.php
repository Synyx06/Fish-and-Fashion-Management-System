<?php
session_start();
include 'conn.php';

// Check if the request is via POST method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $completed = $_POST['completed'];

    // Prepare an SQL statement to update the reminder's completed status
    $stmt = $conn->prepare("UPDATE reminders SET completed = ? WHERE id = ?");
    $stmt->bind_param("ii", $completed, $id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
