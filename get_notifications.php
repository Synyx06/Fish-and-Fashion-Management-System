<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo json_encode([]);
    exit;
}

// Query to get notifications from all relevant tables
$sql = "
    SELECT 
        'admin_registration' as type,
        rn.registration_notif_id as id,
        rn.message,
        rn.created_at as time,
        rn.showcase_id,
        NULL as auctions_id
    FROM registration_notifications rn
    WHERE rn.is_read = 0

    UNION ALL

    SELECT 
        notification_type as type,
        notification_id as id,
        message,
        created_at as time,
        NULL as showcase_id,
        auctions_id
    FROM notifications 
    WHERE notification_type LIKE 'admin_%'
    AND is_read = 0

    UNION ALL

    SELECT 
        'payment_notification' as type,
        bpn.bid_notif_id as id,
        bpn.message,
        bpn.created_at as time,
        NULL as showcase_id,
        bpn.auctions_id
    FROM bid_payment_notifications bpn
    WHERE bpn.is_read = 0

    UNION ALL

    SELECT 
        'order_notification' as type,
        pon.placeorder_notif_id as id,
        pon.notification_message as message,
        pon.created_at as time,
        NULL as showcase_id,
        pon.order_id as auctions_id
    FROM place_order_notif pon
    WHERE pon.is_read = 0

    ORDER BY time DESC
";

$result = $conn->query($sql);
$notifications = [];

while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'id' => $row['id'],
        'message' => $row['message'],
        'time' => $row['time'],
        'type' => $row['type'],
        'showcase_id' => $row['showcase_id'],
        'auctions_id' => $row['auctions_id']
    ];
}

header('Content-Type: application/json');
echo json_encode($notifications);
?>