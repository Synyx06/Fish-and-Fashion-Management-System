<?php
include 'conn.php';
session_start();

if (isset($_POST['auction_id']) && isset($_POST['user_id'])) {
    $auction_id = $_POST['auction_id'];
    $user_id = $_POST['user_id'];
    
    try {
        $conn->begin_transaction();
        
        // Get auction and bid details
        $sql = "SELECT a.fish_name, b.bid_amount, u.name 
                FROM auctions a 
                JOIN bids b ON a.auctions_id = b.auctions_id 
                JOIN users u ON b.user_id = u.user_id
                WHERE a.auctions_id = ? AND b.user_id = ? 
                ORDER BY b.bid_amount DESC LIMIT 1";
                
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $auction_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        
        if ($data) {
            $notification_message = "Congratulations! You won the auction for " . $data['fish_name'] . 
                                 " with a bid of ₱" . number_format($data['bid_amount'], 2) . 
                                 ". Please proceed to payment.";
            
            // Debug log
            error_log("Attempting to insert winner notification for user: " . $user_id . " auction: " . $auction_id);
            
            // Insert into winners_notification table
            $winner_sql = "INSERT INTO winners_notification 
                          (auction_id, user_id, bid_amount, message, payment_status) 
                          VALUES (?, ?, ?, ?, 'pending')";
            $winner_stmt = $conn->prepare($winner_sql);
            
            if (!$winner_stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $winner_stmt->bind_param("iids", 
                $auction_id, 
                $user_id, 
                $data['bid_amount'],
                $notification_message
            );
            
            if (!$winner_stmt->execute()) {
                throw new Exception("Execute failed: " . $winner_stmt->error);
            }
            
            // Update auction status
            $update_sql = "UPDATE auctions SET winner_notified = 1, status = 'completed' WHERE auctions_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $auction_id);
            $update_stmt->execute();
            
            $conn->commit();
            echo "success";
            
            // Debug log
            error_log("Successfully inserted winner notification");
            
        } else {
            throw new Exception("No winning bid found");
        }
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Error in send_winner_notification: " . $e->getMessage());
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: Missing required parameters";
}

$conn->close();
?> 