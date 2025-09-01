<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "sample");
// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to add a bid
function addBid($auction_id, $user_id, $bid_amount) {
    global $conn;
    $bid_time = date("Y-m-d H:i:s"); // Get the current date and time

    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO bids (auction_id, user_id, bid_amount, bid_time) VALUES (?, ?, ?, ?)");

    // Bind parameters
    $stmt->bind_param("iids", $auction_id, $user_id, $bid_amount, $bid_time);

    // Execute the query
    if ($stmt->execute()) {
        echo "Bid placed successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Check if form is submitted
if(isset($_POST['submit_bid'])) {
    // Get form data
    $auction_id = $_POST['auction_id'];
    $user_id = $_POST['user_id'];
    $bid_amount = $_POST['bid_amount'];

    // Add the bid
    addBid($auction_id, $user_id, $bid_amount);
}
?>
