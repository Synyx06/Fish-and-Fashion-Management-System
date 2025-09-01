<?php
include 'conn.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    die(json_encode(['success' => false, 'message' => 'Not authenticated']));
}

// Check if it's a POST request with action parameter
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action'])) {
    die(json_encode(['success' => false, 'message' => 'Invalid request']));
}

$action = $_POST['action'];

try {
    if ($action === 'delete_all') {
        // Start transaction for deleting all notifications
        $conn->begin_transaction();

        // Delete from registration_notifications table
        $stmt = $conn->prepare("DELETE FROM registration_notifications");
        $stmt->execute();
        $stmt->close();

        // Delete from notifications table
        $stmt = $conn->prepare("DELETE FROM notifications");
        $stmt->execute();
        $stmt->close();

        // Delete from bid_payment_notifications table
        $stmt = $conn->prepare("DELETE FROM bid_payment_notifications");
        $stmt->execute();
        $stmt->close();

        // Delete from place_order_notif table
        $stmt = $conn->prepare("DELETE FROM place_order_notif");
        $stmt->execute();
        $stmt->close();

        // Commit the transaction
        $conn->commit();
        echo json_encode(['success' => true]);
    } 
    else if ($action === 'delete') {
        // Check if id and type parameters exist
        if (!isset($_POST['id'], $_POST['type'])) {
            die(json_encode(['success' => false, 'message' => 'Missing parameters']));
        }

        $id = intval($_POST['id']);
        $type = $_POST['type'];

        // Determine which table to delete from based on notification type
        switch ($type) {
            case 'registration_notification':
                $sql = "DELETE FROM registration_notifications WHERE registration_notif_id = ?";
                break;
            case 'payment_notification':
                $sql = "DELETE FROM bid_payment_notifications WHERE bid_notif_id = ?";
                break;
            case 'order_notification':
                $sql = "DELETE FROM place_order_notif WHERE placeorder_notif_id = ?";
                break;
            default:
                $sql = "DELETE FROM notifications WHERE notification_id = ?";
                break;
        }

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete notification']);
        }

        $stmt->close();
    } 
    else {
        die(json_encode(['success' => false, 'message' => 'Invalid action']));
    }
} catch (Exception $e) {
    if ($action === 'delete_all') {
        $conn->rollback();
    }
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
