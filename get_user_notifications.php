<?php
header('Content-Type: application/json');
error_reporting(0);

include 'conn.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Get both winner notifications and payment notifications
    $sql = "SELECT 
                'winner' as notification_type,
                wn.winners_notif_id as id,
                wn.user_id,
                wn.auction_id,
                wn.bid_amount,
                wn.message,
                wn.created_at as time,
                wn.is_read,
                wn.payment_status,
                NULL as payment_id
            FROM winners_notification wn
            WHERE wn.user_id = ? 
            AND wn.is_read = 0
            AND wn.payment_status = 'pending'
            
            UNION ALL
            
            SELECT 
                'payment' as notification_type,
                pn.payment_notif_id as id,
                pn.user_id,
                pn.auctions_id as auction_id,
                pn.bid_amount,
                pn.message,
                pn.created_at as time,
                pn.is_read,
                bp.status as payment_status,
                pn.payment_id
            FROM payment_notifications pn
            JOIN bid_payment bp ON pn.payment_id = bp.payment_id
            WHERE pn.user_id = ? 
            AND pn.is_read = 0
            
            UNION ALL
            
            SELECT 
                'announcement' as notification_type,
                aw.id,
                aw.registration_id_id as user_id,
                NULL as auction_id,
                NULL as bid_amount,
                aw.message,
                aw.created_at as time,
                NULL as is_read,
                NULL as payment_status,
                NULL as payment_id
            FROM announce_winners aw
            WHERE aw.registration_id_id = ? 
            ORDER BY time DESC";

    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("iii", $user_id, $user_id, $user_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $notifications = [];
    
    while ($row = $result->fetch_assoc()) {
        $notificationData = [
            'id' => $row['id'],
            'message' => $row['message'],
            'time' => $row['time'],
            'auction_id' => $row['auction_id'],
            'bid_amount' => $row['bid_amount'],
            'payment_status' => $row['payment_status'],
            'notification_type' => $row['notification_type']
        ];

        // Add winning bid display for winner notifications
        if ($row['notification_type'] === 'winner') {
            $notificationData['winning_bid'] = "Winning Bid: ₱" . number_format($row['bid_amount'], 2);
            $notificationData['action_button'] = "Proceed to Payment";
        }

        $notifications[] = $notificationData;
    }
    
    echo json_encode($notifications);
    
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'user_id' => $user_id
    ]);
}

$stmt->close();
$conn->close();
?> 