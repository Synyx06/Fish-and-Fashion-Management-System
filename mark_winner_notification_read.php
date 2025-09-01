<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user_id'])) {
    echo 'error: User not logged in';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notification_id = intval($_POST['notification_id']);
    $type = $_POST['type'];

    // Update the notification status in the database
    if ($type === 'winner') {
        $sql = "UPDATE winners_notification SET is_read = 1 WHERE winners_notif_id = ? AND user_id = ?";
    } else if ($type === 'payment_status') {
        $sql = "UPDATE payment_notifications SET is_read = 1 WHERE payment_notif_id = ? AND user_id = ?";
    } else if ($type === 'order_status') {
        $sql = "UPDATE order_status_notif SET is_read = 1 WHERE notif_id = ? AND user_id = ?";
    } else if ($type === 'announce_winner') {
        // Add SQL for marking announcement as read
        $sql = "UPDATE announce_winners SET is_read = 1 WHERE announce_winner_id = ? AND user_id = ?";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $notification_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'error: ' . $stmt->error;
    }
}
?>