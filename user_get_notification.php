<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'conn.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch winner notifications
    $winner_sql = "
        SELECT 
            'winner' as notification_type,
            wn.winners_notif_id as id,
            wn.user_id,
            wn.auction_id,
            wn.bid_amount,
            wn.message,
            wn.created_at as time,
            wn.is_read,
            wn.payment_status
        FROM winners_notification wn
        WHERE wn.user_id = ? 
        AND wn.is_read = 0
        AND wn.payment_status = 'pending'
        ORDER BY wn.created_at DESC";

    // Fetch payment notifications
    $payment_sql = "
        SELECT 
            'payment_status' as notification_type,
            pn.payment_notif_id as id,
            pn.user_id,
            pn.auctions_id as auction_id,
            pn.bid_amount,
            pn.message,
            pn.created_at as time,
            pn.is_read,
            bp.status as payment_status
        FROM payment_notifications pn
        JOIN bid_payment bp ON pn.payment_id = bp.payment_id
        WHERE pn.user_id = ? 
        AND pn.is_read = 0
        ORDER BY pn.created_at DESC";

    // Fetch order status notifications
    $order_status_sql = "
        SELECT 
            'order_status' as notification_type,
            osn.notif_id as id,
            osn.order_id,
            osn.notification as message,
            osn.created_at as time,
            osn.is_read
        FROM order_status_notif osn
        WHERE osn.user_id = ? AND osn.is_read = 0
        ORDER BY osn.created_at DESC";

    // Fetch announce winner notifications
    $announce_winner_sql = "
        SELECT 
            'announce_winner' as notification_type,
            aw.announce_winner_id as id,
            aw.registration_id,
            aw.message,
            aw.created_at as time,
            aw.is_read,
            aw.user_id
        FROM announce_winners aw
        WHERE aw.user_id = ? 
        AND aw.is_read = 0
        ORDER BY aw.created_at DESC";

    // Prepare and execute winner notifications query
    $stmt = $conn->prepare($winner_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $winner_result = $stmt->get_result();

    // Prepare and execute payment notifications query
    $stmt = $conn->prepare($payment_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $payment_result = $stmt->get_result();

    // Prepare and execute order status notifications query
    $stmt = $conn->prepare($order_status_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $order_status_result = $stmt->get_result();

    // Prepare and execute announce winner notifications query
    $stmt = $conn->prepare($announce_winner_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $announce_winners_result = $stmt->get_result();

    $notifications = [];

    // Fetch winner notifications
    while ($row = $winner_result->fetch_assoc()) {
        $notifications[] = [
            'notification_type' => $row['notification_type'],
            'id' => $row['id'],
            'auction_id' => $row['auction_id'],
            'bid_amount' => $row['bid_amount'],
            'message' => $row['message'],
            'created_at' => date('Y-m-d H:i:s', strtotime($row['time'])),
            'is_read' => $row['is_read'],
            'payment_status' => $row['payment_status']
        ];
    }

    // Fetch payment notifications
    while ($row = $payment_result->fetch_assoc()) {
        $notifications[] = [
            'notification_type' => $row['notification_type'],
            'id' => $row['id'],
            'auction_id' => $row['auction_id'],
            'bid_amount' => $row['bid_amount'],
            'message' => $row['message'],
            'created_at' => date('Y-m-d H:i:s', strtotime($row['time'])),
            'is_read' => $row['is_read'],
            'payment_status' => $row['payment_status']
        ];
    }

    // Fetch order status notifications
    while ($row = $order_status_result->fetch_assoc()) {
        $notifications[] = [
            'notification_type' => $row['notification_type'],
            'id' => $row['id'],
            'order_id' => $row['order_id'],
            'message' => $row['message'],
            'created_at' => date('Y-m-d H:i:s', strtotime($row['time'])),
            'is_read' => $row['is_read']
        ];
    }

    // Fetch announce winner notifications
    while ($row = $announce_winners_result->fetch_assoc()) {
        $notifications[] = [
            'notification_type' => $row['notification_type'],
            'id' => $row['id'],
            'registration_id' => $row['registration_id'],
            'message' => $row['message'],
            'created_at' => date('Y-m-d H:i:s', strtotime($row['time'])),
            'is_read' => $row['is_read']
        ];
    }

    echo json_encode($notifications);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>