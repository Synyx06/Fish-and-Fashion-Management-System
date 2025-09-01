<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

include 'conn.php';

// Function to send SSE data
function sendSSE($data) {
    echo "data: " . json_encode($data) . "\n\n";
    ob_flush();
    flush();
}

while (true) {
    $sql = "SELECT n.*, u.name as user_name, a.fish_name 
            FROM notifications n
            JOIN users u ON n.user_id = u.user_id
            JOIN auctions a ON n.auctions_id = a.auctions_id
            WHERE n.is_read = 0
            ORDER BY n.created_at DESC
            LIMIT 5";

    $result = $conn->query($sql);
    $notifications = array();

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $notifications[] = array(
                'id' => $row['notification_id'],
                'message' => $row['message'],
                'time' => $row['created_at']
            );
        }
    }

    sendSSE($notifications);
    
    // Sleep for 3 seconds before next check
    sleep(3);
}
?> 