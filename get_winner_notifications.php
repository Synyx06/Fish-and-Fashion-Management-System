<?php
include 'conn.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT wn.*, a.fish_name 
        FROM winners_notification wn
        JOIN auctions a ON wn.auction_id = a.auctions_id
        WHERE wn.user_id = ? 
        AND (wn.is_read = 0 OR wn.payment_status = 'accepted')
        ORDER BY wn.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

echo json_encode($notifications);

$stmt->close();
$conn->close();
?> 