<?php
// Start the session
session_start();

// Database connection
include 'conn.php';


// Retrieve user ID from session
$user_id = $_SESSION['user_id'];

// Query to select auctions ordered by end date in descending order and highest bid
$sql = "SELECT auctions.*, 
               IFNULL(MAX(bids.bid_amount), 'No bids yet') AS highest_bid,
               n.message as winner_notification
        FROM auctions
        LEFT JOIN bids ON auctions.auctions_id = bids.auctions_id
        LEFT JOIN notifications n ON auctions.auctions_id = n.auctions_id
        WHERE n.user_id = ? AND n.notification_type = 'winner'
        AND n.is_read = 0
        GROUP BY auctions.auctions_id
        ORDER BY auctions.end_date DESC";
$result = $conn->query($sql);

// Store auction data in an array
$auctions = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $auctions[] = $row;
    }
}

// Query to fetch user's bids for all auctions
$user_bids = [];
if (!empty($auctions)) {
    $auction_ids = array_column($auctions, 'auctions_id');
    $auction_ids_str = implode(',', $auction_ids);
    $user_bid_sql = "SELECT auctions_id, bid_amount FROM bids WHERE user_id = $user_id AND auctions_id IN ($auction_ids_str)";
    $user_bid_result = $conn->query($user_bid_sql);

    if ($user_bid_result->num_rows > 0) {
        while ($row = $user_bid_result->fetch_assoc()) {
            $user_bids[$row['auctions_id']] = $row['bid_amount'];
        }
    }
}

// Prepare the response data
$response = [
    'auctions' => $auctions,
    'user_bids' => $user_bids,
    'current_date' => date("Y-m-d H:i:s")
];

// Send JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
