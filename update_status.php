<?php
session_start();
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    // Update the order status in the database
    $sql = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Check the status and create notifications accordingly
        if (in_array($status, ['Delivered', 'Accepted', 'Cancelled'])) {
            // Fetch the user_id from the orders table
            $user_sql = "SELECT user_id FROM orders WHERE order_id = ?";
            $user_stmt = $conn->prepare($user_sql);
            $user_stmt->bind_param("i", $order_id);
            $user_stmt->execute();
            $user_stmt->bind_result($user_id);
            $user_stmt->fetch();
            $user_stmt->close();

            // Prepare notification message based on status
            $notification = "Your order ID $order_id has been marked as $status.";
            $is_read = 0; // Default value for unread notifications

            // Insert notification into order_status_notif table
            $notif_sql = "INSERT INTO order_status_notif (user_id, order_id, notification, notification_type, created_at, is_read) VALUES (?, ?, ?, 'order_status', NOW(), ?)";
            $notif_stmt = $conn->prepare($notif_sql);
            $notif_stmt->bind_param("iisi", $user_id, $order_id, $notification, $is_read);
            if (!$notif_stmt->execute()) {
                error_log("Error inserting notification: " . $notif_stmt->error);
            } else {
                error_log("Notification inserted successfully.");
            }
            $notif_stmt->close();
        }
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }

    $stmt->close();
}
?>
