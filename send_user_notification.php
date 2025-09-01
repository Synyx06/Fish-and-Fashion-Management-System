<?php
include 'conn.php';

function sendUserNotification($user_id, $auction_id, $notification_type, $message) {
    global $conn;
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Get auction details
        $auction_sql = "SELECT fish_name, current_bid FROM auctions WHERE auctions_id = ?";
        $auction_stmt = $conn->prepare($auction_sql);
        $auction_stmt->bind_param("i", $auction_id);
        $auction_stmt->execute();
        $auction_result = $auction_stmt->get_result();
        $auction_data = $auction_result->fetch_assoc();
        
        // Insert notification
        $notification_sql = "INSERT INTO notifications 
                           (user_id, auctions_id, message, created_at, is_read, bid_amount, notification_type) 
                           VALUES (?, ?, ?, NOW(), 0, ?, ?)";
        $notify_stmt = $conn->prepare($notification_sql);
        $notify_stmt->bind_param("iisds", 
            $user_id, 
            $auction_id, 
            $message,
            $auction_data['current_bid'],
            $notification_type
        );
        
        $notify_stmt->execute();
        
        // Commit transaction
        $conn->commit();
        return true;
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        return false;
    }
}
?> 