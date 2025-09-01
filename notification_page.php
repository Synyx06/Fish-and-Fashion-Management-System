<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit;
}

// Function to get notification icon based on type
function getNotificationIcon($type)
{
    switch ($type) {
        case 'winner':
            return 'fa-trophy text-success'; // Green icon for winner notifications
        case 'payment_status':
            return 'fa-money-bill text-warning'; // Yellow icon for payment notifications
        case 'order_status':
            return 'fa-box text-info'; // Blue icon for order status notifications
        default:
            return 'fa-bell text-secondary'; // Gray icon for default notifications
    }
}

// Function to get notification link based on type
function getNotificationLink($notification)
{
    switch ($notification['notification_type']) {
        case 'payment_status':
            return "user_payments.php?id=" . $notification['id']; // Link for payment notifications
        case 'winner':
            return "bid_payment.php?winners_notif_id=" . $notification['id']; // Link for winner notifications
        case 'order_status':
            return "orders.php?order_id=" . $notification['auction_id']; // Link for order status notifications
        case 'announce_winner':
            return "event_winners.php?event_id=" . $notification['auction_id']; // Link for announce_winner notifications   
        default:
            return '#'; // Default link
    }
}

// Fetch notifications for the logged-in user
$user_id = $_SESSION['user_id'];
$sql = "
    SELECT 
        'winner' as notification_type,
        wn.winners_notif_id as id,
        wn.message,
        wn.created_at as time,
        wn.auction_id,
        wn.is_read
    FROM winners_notification wn
    WHERE wn.user_id = ?
    
    UNION ALL

    SELECT 
        'order_status' as notification_type,
        os.notif_id as id,
        os.notification as message,
        os.created_at as time,
        os.order_id as auction_id,
        os.is_read
    FROM order_status_notif os
    WHERE os.user_id = ?

    UNION ALL

    SELECT 
        'payment' as notification_type,
        pn.payment_notif_id as id,
        pn.message,
        pn.created_at as time,
        pn.auctions_id as auction_id,
        pn.is_read
    FROM payment_notifications pn
    WHERE pn.user_id = ?

    UNION ALL

    SELECT 
        'announce_winner' as notification_type,
        aw.announce_winner_id as id,
        aw.message,
        aw.created_at as time,
        aw.registration_id as auction_id,
        aw.is_read
    FROM announce_winners aw
    WHERE aw.user_id = ?

    ORDER BY time DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Your Notifications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Font Awesome for icons -->
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <?php include 'user_navbar.php'; ?>
            <div class="container">
                <h1>Your Notifications</h1>
                <div class="notification-list">
                    <?php if (empty($notifications)): ?>
                        <div class="notification-item no-notifications">No notifications found.</div>
                    <?php else: ?>
                        <div class="notification-header">
                            <button class="delete-all-btn" onclick="deleteAllNotifications()">
                                <i class="fas fa-trash-alt"></i> Delete All Notifications
                            </button>
                        </div>
                        <?php foreach ($notifications as $notification): ?>
                            <div class="notification-wrapper">
                                <a href="<?php echo getNotificationLink($notification); ?>" class="notification-item <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>">
                                    <div class="notification-icon">
                                        <i class="fas <?php echo getNotificationIcon($notification['notification_type']); ?>"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p><?php echo htmlspecialchars($notification['message']); ?></p>
                                        <small><?php echo date('M d, Y H:i', strtotime($notification['time'])); ?></small>
                                    </div>
                                </a>
                                <button class="delete-btn" onclick="deleteNotification('<?php echo $notification['id']; ?>', '<?php echo $notification['notification_type']; ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;

    }

    .container {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        color: #333;
    }

    .notification-list {
        margin-top: 20px;
    }

    .notification-header {
        margin-bottom: 20px;
        text-align: right;
    }

    .notification-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .notification-item {
        flex-grow: 1;
        display: flex;
        align-items: center;
        padding: 15px;
        border-radius: 5px;
        background-color: #f8f9fa;
        border-left: 4px solid #007bff;
        transition: background-color 0.3s;
        text-decoration: none; /* Remove underline from links */
        color: inherit; /* Inherit text color */
    }

    .notification-item:hover {
        background-color: #e9ecef;
    }

    .notification-icon {
        margin-right: 15px;
        font-size: 24px;
    }

    .notification-content {
        flex-grow: 1;
    }

    .notification-item.unread {
        background-color: #e8f4ff;
    }

    .notification-item.read {
        background-color: #f1f1f1;
    }

    .no-notifications {
        text-align: center;
        color: #666;
        padding: 20px;
    }

    .delete-btn {
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 8px 12px;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .delete-btn:hover {
        background-color: #c82333;
    }

    .delete-all-btn {
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 10px 20px;
        cursor: pointer;
        transition: background-color 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .delete-all-btn:hover {
        background-color: #c82333;
    }

    .delete-all-btn i {
        font-size: 16px;
    }
</style>

<!-- Add jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function deleteNotification(id, type) {
        if (confirm('Are you sure you want to delete this notification?')) {
            $.ajax({
                url: 'process_notification.php',
                method: 'POST',
                data: {
                    action: 'delete',
                    id: id,
                    type: type
                },
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        // Find and remove the notification element
                        const notificationElement = $(`button[onclick="deleteNotification('${id}', '${type}')"]`).closest('.notification-wrapper');
                        notificationElement.fadeOut(300, function() {
                            $(this).remove();
                            // Check if there are any notifications left
                            if ($('.notification-wrapper').length === 0) {
                                $('.notification-list').html('<div class="notification-item no-notifications">No notifications found.</div>');
                            }
                        });
                    } else {
                        alert('Error deleting notification: ' + result.message);
                    }
                },
                error: function() {
                    alert('Error occurred while deleting notification');
                }
            });
        }
    }

    function deleteAllNotifications() {
        if (confirm('Are you sure you want to delete all notifications? This action cannot be undone.')) {
            $.ajax({
                url: 'process_notification.php',
                method: 'POST',
                data: {
                    action: 'delete_all'
                },
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        // Remove all notifications with animation
                        $('.notification-wrapper').fadeOut(300, function() {
                            $('.notification-list').html('<div class="notification-item no-notifications">No notifications found.</div>');
                        });
                    } else {
                        alert('Error deleting notifications: ' + result.message);
                    }
                },
                error: function() {
                    alert('Error occurred while deleting notifications');
                }
            });
        }
    }
</script>
</html>