<?php
include 'conn.php';
session_start();

if (isset($_GET['id'])) {
    $auction_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT a.*, b.bid_amount as winning_bid
            FROM auctions a
            JOIN bids b ON a.auctions_id = b.auctions_id
            WHERE a.auctions_id = ? AND b.user_id = ?
            ORDER BY b.bid_amount DESC LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $auction_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    header('Content-Type: application/json');
    echo json_encode($data);
}
?> 