<?php
include 'conn.php';

if (isset($_POST['auction_id'])) {
    $auction_id = $_POST['auction_id'];
    $current_time = date('Y-m-d H:i:s');
    
    // Update the auction status
    $sql = "UPDATE auctions 
            SET status = 'ended' 
            WHERE auctions_id = ? 
            AND end_date <= ? 
            AND (status = 'active' OR status IS NULL)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $auction_id, $current_time);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo "success";
    } else {
        echo "no update needed";
    }
    $stmt->close();
} else {
    echo "error: no auction id provided";
}

$conn->close();
?> 