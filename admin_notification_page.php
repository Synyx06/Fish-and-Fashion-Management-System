<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: log_in.php'); // Redirect to login if not logged in
    exit;
}

// Function to get the notification link based on type
function getAdminNotificationLink($notification) {
    if ($notification['type'] === 'registration_notification') {
        return 'event_entries.php?showcase_id=' . $notification['showcase_id'];
    } else if ($notification['type'] === 'payment_notification') {
        return 'payment.php?payment_id=' . $notification['id'];
    } else if ($notification['type'] === 'order_notification') {
        return 'admin_orders.php?order_id=' . $notification['auctions_id'];
    } else {
        return 'view_bids.php?id=' . $notification['auctions_id'];
    }
}

// Function to get the icon based on notification type
function getNotificationIcon($type) {
    switch ($type) {
        case 'registration_notification':
            return 'fa-user-plus'; // Icon for registration notifications
        case 'payment_notification':
            return 'fa-money-bill-wave'; // Icon for payment notifications
        case 'order_notification':
            return 'fa-shopping-cart'; // Icon for order notifications
        default:
            return 'fa-gavel'; // Default icon for other notifications
    }
}

// Query to get notifications from all relevant tables
$sql = "
    SELECT 
        'registration_notification' as type,
        rn.registration_notif_id as id,
        rn.message,
        rn.created_at as time,
        rn.showcase_id,
        NULL as auctions_id,
        rn.is_read
    FROM registration_notifications rn

    UNION ALL

    SELECT 
        notification_type as type,
        notification_id as id,
        message,
        created_at as time,
        NULL as showcase_id,
        auctions_id,
        is_read
    FROM notifications 

    UNION ALL

    SELECT 
        'payment_notification' as type,
        bpn.bid_notif_id as id,
        bpn.message,
        bpn.created_at as time,
        NULL as showcase_id,
        bpn.auctions_id,
        bpn.is_read
    FROM bid_payment_notifications bpn

    UNION ALL

    SELECT 
        'order_notification' as type,
        pon.placeorder_notif_id as id,
        pon.notification_message as message,
        pon.created_at as time,
        NULL as showcase_id,
        pon.order_id as auctions_id,
        pon.is_read
    FROM place_order_notif pon

    ORDER BY time DESC
";

$result = $conn->query($sql);
$notifications = [];

while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'id' => $row['id'],
        'message' => $row['message'],
        'time' => $row['time'],
        'type' => $row['type'],
        'showcase_id' => $row['showcase_id'],
        'auctions_id' => $row['auctions_id'],
        'is_read' => $row['is_read']
    ];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Admin Notifications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Font Awesome for icons -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }

        .container {
            max-width: 800px;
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

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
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

        .notification-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .notification-item {
            flex-grow: 1;
            padding: 15px;
            border-radius: 5px;
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            height: 80px;
        }

        .notification-item:hover {
            background-color: #e9ecef;
        }

        .notification-time {
            font-size: 0.8em;
            color: #666;
            margin-left: auto;
        }

        .notification-icon {
            margin-right: 10px;
            color: #007bff;
            font-size: 1.5em;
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

        .notification-item.registration_notification .notification-icon {
            color: #007bff;
        }

        .notification-item.payment_notification .notification-icon {
            color: #28a745;
        }

        .notification-item.order_notification .notification-icon {
            color: #ffc107;
        }

        .notification-item.default_notification .notification-icon {
            color: #dc3545;
        }

        .notification-item.read {
            background-color: #e9ecef;
        }

        .notification-item.unread {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
        }

        a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="container">
                <div class="notification-header">
                    <h1>Admin Notifications</h1>
                    <?php if (!empty($notifications)): ?>
                        <button class="delete-all-btn" onclick="deleteAllNotifications()">
                            <i class="fas fa-trash-alt"></i> Delete All
                        </button>
                    <?php endif; ?>
                </div>
                <div class="notification-list">
                    <?php if (empty($notifications)): ?>
                        <div class="notification-item">No notifications found.</div>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                            <div class="notification-wrapper">
                                <div class="notification-item <?php echo htmlspecialchars($notification['type']); ?> <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>">
                                    <i class="fas <?php echo getNotificationIcon($notification['type']); ?> notification-icon"></i>
                                    <a href="<?php echo getAdminNotificationLink($notification); ?>">
                                        <strong><?php echo htmlspecialchars($notification['message']); ?></strong>
                                    </a>
                                    <div class="notification-time"><?php echo date('M d, Y H:i', strtotime($notification['time'])); ?></div>
                                </div>
                                <button class="delete-btn" onclick="deleteNotification('<?php echo $notification['id']; ?>', '<?php echo $notification['type']; ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function deleteNotification(id, type) {
            if (confirm('Are you sure you want to delete this notification?')) {
                $.ajax({
                    url: 'admin_process_notification.php',
                    method: 'POST',
                    data: {
                        action: 'delete',
                        id: id,
                        type: type
                    },
                    success: function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            const notificationElement = $(`button[onclick="deleteNotification('${id}', '${type}')"]`).closest('.notification-wrapper');
                            notificationElement.fadeOut(300, function() {
                                $(this).remove();
                                // Check if there are any notifications left
                                if ($('.notification-wrapper').length === 0) {
                                    $('.notification-list').html('<div class="notification-item">No notifications found.</div>');
                                    $('.delete-all-btn').remove();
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
                    url: 'admin_process_notification.php',
                    method: 'POST',
                    data: {
                        action: 'delete_all'
                    },
                    success: function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            $('.notification-wrapper').fadeOut(300, function() {
                                $('.notification-list').html('<div class="notification-item">No notifications found.</div>');
                                $('.delete-all-btn').remove();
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
</body>

</html>