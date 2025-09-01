<?php
// Fetch payment notifications
$notifications_sql = "SELECT pn.*, a.fish_name 
                     FROM payment_notifications pn
                     JOIN auctions a ON pn.auctions_id = a.auctions_id 
                     WHERE pn.user_id = ? 
                     ORDER BY pn.created_at DESC";
$stmt = $conn->prepare($notifications_sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$notifications = $stmt->get_result();
?>

<div class="notifications-container">
    <?php while($notification = $notifications->fetch_assoc()): ?>
        <div class="notification <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>">
            <p><?php echo htmlspecialchars($notification['message']); ?></p>
            <small><?php echo date('M d, Y H:i', strtotime($notification['created_at'])); ?></small>
        </div>
    <?php endwhile; ?>
</div>

<style>
.notifications-container {
    max-width: 600px;
    margin: 20px auto;
}

.notification {
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 5px;
    background-color: #f8f9fa;
    border-left: 4px solid #007bff;
}

.notification.unread {
    background-color: #e8f4ff;
}

.notification p {
    margin: 0;
    color: #333;
}

.notification small {
    color: #666;
}
</style> 