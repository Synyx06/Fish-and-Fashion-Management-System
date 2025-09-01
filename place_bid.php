<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

// Check if all required data is present
if (!isset($_POST['auctions_id']) || !isset($_POST['bid_amount'])) {
    echo "Missing required data";
    exit();
}

$user_id = $_SESSION['user_id'];
$auctions_id = $_POST['auctions_id'];
$bid_amount = $_POST['bid_amount'];

// Validate auction exists and is still active
$auction_sql = "SELECT starting_price, end_date, status FROM auctions WHERE auctions_id = ?";
$stmt = $conn->prepare($auction_sql);
$stmt->bind_param("i", $auctions_id);
$stmt->execute();
$auction_result = $stmt->get_result();
$auction = $auction_result->fetch_assoc();

if (!$auction) {
    echo "Auction not found";
    exit();
}

// Check if auction has ended
$end_date = new DateTime($auction['end_date'], new DateTimeZone('Asia/Manila'));
$current_date = new DateTime('now', new DateTimeZone('Asia/Manila'));
if ($current_date > $end_date || $auction['status'] === 'ended') {
    echo "This auction has ended";
    exit();
}

// Get current highest bid
$highest_bid_sql = "SELECT MAX(bid_amount) as highest_bid FROM bids WHERE auctions_id = ?";
$stmt = $conn->prepare($highest_bid_sql);
$stmt->bind_param("i", $auctions_id);
$stmt->execute();
$highest_result = $stmt->get_result();
$highest_bid = $highest_result->fetch_assoc();

$minimum_bid = max($auction['starting_price'], ($highest_bid['highest_bid'] ?? 0));

// Validate bid amount
if ($bid_amount <= $minimum_bid) {
    echo "Bid amount must be higher than current highest bid (₱" . number_format($minimum_bid, 2) . ")";
    exit();
}

// Insert the new bid
try {
    // Start transaction
    $conn->begin_transaction();

    // Insert bid
    $insert_sql = "INSERT INTO bids (auctions_id, user_id, bid_amount, bid_date) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("iid", $auctions_id, $user_id, $bid_amount);
    $stmt->execute();

    // Get user data for notification
    $user_sql = "SELECT name FROM users WHERE user_id = ?";
    $user_stmt = $conn->prepare($user_sql);
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();

    // Create notification for admin
    $admin_notification_sql = "INSERT INTO notifications (auctions_id, user_id, message, created_at, is_read, bid_amount, notification_type) 
                             VALUES (?, ?, ?, NOW(), 0, ?, 'admin_bid')";
    $notify_stmt = $conn->prepare($admin_notification_sql);
    $notification_message = $user_data['name'] . " placed a bid of ₱" . number_format($bid_amount, 2);
    $notify_stmt->bind_param("iisi", $auctions_id, $user_id, $notification_message, $bid_amount);
    $notify_stmt->execute();

    // Commit transaction
    $conn->commit();
    echo "success";

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo "Error placing bid: " . $e->getMessage();
}

$conn->close();
?>
