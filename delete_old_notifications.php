<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit;
}

// Calculate the date 3 weeks ago
$date_threshold = date('Y-m-d H:i:s', strtotime('-3 weeks'));

// Delete notifications older than 3 weeks
$sql = "DELETE FROM notifications WHERE created_at < '$date_threshold'";
if ($conn->query($sql) === TRUE) {
    echo "Old notifications deleted successfully.";
} else {
    echo "Error deleting notifications: " . $conn->error;
}

// Close connection
$conn->close();
?>