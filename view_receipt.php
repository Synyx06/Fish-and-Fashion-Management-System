<?php
session_start();
include 'conn.php';

if (!isset($_GET['payment_id'])) {
    echo "No payment ID provided.";
    exit;
}

$payment_id = intval($_GET['payment_id']);

// Fetch payment details from the database
$sql = "SELECT * FROM bid_payment WHERE payment_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $payment = $result->fetch_assoc();
    // Display the receipt details
    echo "<h1>Receipt for Payment ID: " . htmlspecialchars($payment['payment_id']) . "</h1>";
    echo "<p>Amount: ₱" . number_format($payment['bid_amount'], 2) . "</p>";
    echo "<p>Status: " . htmlspecialchars($payment['status']) . "</p>";
    // Add more details as needed
} else {
    echo "Payment not found.";
}
?>