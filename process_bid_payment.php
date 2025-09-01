<?php
session_start();
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have already validated and processed the payment
    $user_id = $_POST['user_id']; // Get user ID from the form
    $auction_id = $_POST['auction_id']; // Get auction ID from the form
    $bid_amount = $_POST['bid_amount']; // Get bid amount from the form
    $payment_id = $_POST['payment_id']; // Get payment ID from the form

    // Start transaction
    $conn->begin_transaction();

    try {
        // Update payment status
        $update_sql = "UPDATE bid_payment SET status = 'accepted' WHERE user_id = ? AND auctions_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ii", $user_id, $auction_id);
        $stmt->execute();

        // Commit transaction
        $conn->commit();
        $_SESSION['success_message'] = "Payment processed successfully.";
        header("Location: payment.php");
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
        header("Location: payment.php");
        exit();
    }
}
?> 