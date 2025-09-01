<?php
header('Content-Type: application/json');
include 'conn.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

try {
    $sql = "SELECT 
                pn.*,
                a.fish_name,
                bp.status as payment_status
            FROM payment_notifications pn
            JOIN auctions a ON pn.auctions_id = a.auctions_id
            JOIN bid_payment bp ON pn.payment_id = bp.payment_id
            WHERE pn.user_id = ? 
            ORDER BY pn.created_at DESC
            LIMIT 10";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = [
            'id' => $row['payment_notif_id'],
            'message' => $row['message'],
            'created_at' => $row['created_at'],
            'bid_amount' => $row['bid_amount'],
            'fish_name' => $row['fish_name'],
            'payment_status' => $row['payment_status'],
            'is_read' => $row['is_read']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>
