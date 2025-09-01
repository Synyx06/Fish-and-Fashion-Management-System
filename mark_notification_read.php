<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['admin_id']) || !isset($_POST['notification_id'])) {
    echo 'error: Missing parameters';
    exit;
}

$notification_id = $_POST['notification_id'];
$notification_type = $_POST['type'] ?? 'admin_registration';

try {
    // Prepare the SQL statement based on notification type
    if ($notification_type === 'admin_registration') {
        // Update registration notification
        $sql = "UPDATE registration_notifications 
                SET is_read = 1 
                WHERE registration_notif_id = ?";
    } else if ($notification_type === 'payment_notification') {
        // Update payment confirmation notification
        $sql = "UPDATE bid_payment_notifications 
                SET is_read = 1 
                WHERE bid_notif_id = ?";
    } else if ($notification_type === 'order_notification') {
        // Update order notification
        $sql = "UPDATE place_order_notif 
                SET is_read = 1 
                WHERE placeorder_notif_id = ?";
    } else {
        // Update regular notification
        $sql = "UPDATE notifications 
                SET is_read = 1 
                WHERE notification_id = ?";
    }
    
    // Prepare and execute the statement
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("SQL prepare error: " . $conn->error);
        echo 'error: SQL prepare error';
        exit;
    }

    $stmt->bind_param("i", $notification_id);
    
    if ($stmt->execute()) {
        echo 'success';
    } else {
        error_log("SQL execute error: " . $stmt->error);
        echo 'error: SQL execute error';
    }
} catch (Exception $e) {
    error_log("Error marking notification as read: " . $e->getMessage());
    echo 'error: Exception occurred';
}
?>