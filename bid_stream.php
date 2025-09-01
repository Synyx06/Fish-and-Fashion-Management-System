<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

include 'conn.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    exit();
}

$user_id = $_SESSION['user_id'];

while (true) {
    $sql = "SELECT a.*, 
            COALESCE(MAX(b.bid_amount), a.starting_price) as current_price,
            (SELECT bid_amount 
             FROM bids 
             WHERE user_id = ? AND auctions_id = a.auctions_id 
             ORDER BY bid_amount DESC 
             LIMIT 1) as user_bid,
            CASE 
                WHEN end_date <= NOW() OR status = 'ended' THEN 1 
                ELSE 0 
            END as is_ended
            FROM auctions a
            LEFT JOIN bids b ON a.auctions_id = b.auctions_id
            GROUP BY a.auctions_id
            ORDER BY a.end_date DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $auctions = [];
    while ($row = $result->fetch_assoc()) {
        $auctions[] = $row;
    }

    echo "data: " . json_encode($auctions) . "\n\n";
    
    ob_flush();
    flush();
    
    sleep(1);
} 