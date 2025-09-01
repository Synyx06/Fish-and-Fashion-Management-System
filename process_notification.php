<?php
include 'conn.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Not authenticated']));
}

// Check if it's a POST request with action parameter
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action'])) {
    die(json_encode(['success' => false, 'message' => 'Invalid request']));
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'];

try {
    if ($action === 'delete_all') {
        // Start transaction for deleting all notifications
        $conn->begin_transaction();

        // Delete from winners_notification table
        $stmt = $conn->prepare("DELETE FROM winners_notification WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        // Delete from order_status_notif table
        $stmt = $conn->prepare("DELETE FROM order_status_notif WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        // Delete from payment_notifications table
        $stmt = $conn->prepare("DELETE FROM payment_notifications WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        // Delete from announce_winners table
        $stmt = $conn->prepare("DELETE FROM announce_winners WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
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
            case 'winner':
                $sql = "DELETE FROM winners_notification WHERE winners_notif_id = ? AND user_id = ?";
                break;
            case 'order_status':
                $sql = "DELETE FROM order_status_notif WHERE notif_id = ? AND user_id = ?";
                break;
            case 'payment':
                $sql = "DELETE FROM payment_notifications WHERE payment_notif_id = ? AND user_id = ?";
                break;
            case 'announce_winner':
                $sql = "DELETE FROM announce_winners WHERE announce_winner_id = ? AND user_id = ?";
                break;
            default:
                die(json_encode(['success' => false, 'message' => 'Invalid notification type']));
        }

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $user_id);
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
