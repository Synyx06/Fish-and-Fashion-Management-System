<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'conn.php';


// Assuming user ID is stored in session upon login
$user_id = $_SESSION['user_id'];

// Fix the SQL query - removed the extra comma
$sql = "SELECT name,profile_picture FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $profile_picture);
$stmt->fetch();
$stmt->close();

?>

<!DOCTYPE html>
<html>

<head>
    <style>
        .body {
            margin: 5px;
        }

        .navbar {
            border-radius: 10px;
            z-index: 1000;
        }

        .winner-notification {
            background-color: #e8f5e9;
            border-left: 4px solid #28a745;
        }

        .winner-notification:hover {
            background-color: #c8e6c9;
        }

        .status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            position: absolute;
            bottom: 0;
            right: 0;
        }

        .text-danger {
            color: #dc3545 !important;
            font-weight: bold;
        }

        .notification-count {
            position: absolute;
            top: 0;
            right: 0;
            transform: translate(50%, -50%);
        }

        .dropdown-list {
            min-width: 300px;
            padding: 0;
        }

        .dropdown-list .dropdown-header {
            background-color: #4e73df;
            border: 1px solid #4e73df;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            color: #fff;
        }

        .dropdown-list .dropdown-item {
            white-space: normal;
            padding: 0.5rem 1rem;
            border-left: 1px solid #e3e6f0;
            border-right: 1px solid #e3e6f0;
            border-bottom: 1px solid #e3e6f0;
        }

        .icon-circle {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .badge-counter {
            position: absolute;
            transform: scale(0.7);
            transform-origin: top right;
            right: 0.25rem;
            margin-top: -0.25rem;
        }

        .navbar-nav .nav-item.dropdown .dropdown-toggle::after {
            display: none;
        }

        .badge-counter {
            position: absolute;
            transform: scale(0.7);
            transform-origin: top right;
            right: 0.25rem;
            top: 0.25rem;
            padding: 0.25em 0.4em;
            font-size: 75%;
            font-weight: 700;
            border-radius: 0.35rem;
        }

        .dropdown-list {
            padding: 0;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
        }

        .dropdown-list .dropdown-header {
            background-color: #4e73df;
            border: 1px solid #4e73df;
            padding: 0.75rem 1rem;
            color: #fff;
            font-weight: 800;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1rem;
        }

        .dropdown-list .dropdown-item {
            white-space: normal;
            padding: 0.5rem 1rem;
            border-left: 1px solid #e3e6f0;
            border-right: 1px solid #e3e6f0;
            border-bottom: 1px solid #e3e6f0;
        }

        .icon-circle {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #4e73df;
        }

        .icon-circle.bg-success {
            background-color: #1cc88a !important;
        }

        .icon-circle i {
            font-size: 1rem;
            color: #fff;
        }

        .small.text-gray-500 {
            font-size: 80%;
            font-weight: 400;
            color: #858796 !important;
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }

        .animated--grow-in {
            animation-name: growIn;
            animation-duration: 200ms;
            animation-timing-function: transform cubic-bezier(0.18, 1.25, 0.4, 1), opacity cubic-bezier(0, 1, 0.4, 1);
        }

        @keyframes growIn {
            0% {
                transform: scale(0.9);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Notification Badge Styling */
        .badge-danger.badge-counter {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 3px 6px;
            font-size: 10px;
            font-weight: 700;
            color: #fff;
            background-color: #dc3545;
            border-radius: 50%;
            transform: none;
            min-width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1px #dc3545;
        }

        /* Bell Icon Container */
        .nav-item.dropdown.no-arrow.mx-1 {
            position: relative;
        }

        /* Bell Icon Styling */
        .nav-link .fas.fa-bell {
            font-size: 20px;
            color: #5a5c69;
            position: relative;
        }

        /* Notification Badge Styling - Adjusted positioning */
        .badge-danger.badge-counter {
            position: absolute;
            top: 20px;
            /* Adjusted up */
            right: -8px;
            /* Adjusted right */
            padding: 2px 5px;
            /* Smaller padding */
            font-size: 11px;
            /* Smaller font size */
            font-weight: 600;
            color: #fff;
            background-color: #dc3545;
            border-radius: 10px;
            min-width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #fff;
            box-shadow: 0 0 0 1px #dc3545;
            z-index: 1;
        }

        /* Update the notification link container */
        .nav-link {
            position: relative;
            padding: 0.5rem 0.75rem;
        }

        /* Ensure proper positioning of the bell icon container */
        .nav-item.dropdown.no-arrow.mx-1 .nav-link {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Notification Dropdown Position */
        .dropdown-list.dropdown-menu {
            margin-top: 10px;
            right: -5px;
        }

        /* Update existing dropdown styles */
        .dropdown-list {
            min-width: 300px;
            padding: 0;
        }

        .dropdown-list .dropdown-header {
            background-color: #4e73df;
            border: 1px solid #4e73df;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            color: #fff;
        }

        .dropdown-list .dropdown-item {
            white-space: normal;
            padding: 0.5rem 1rem;
            border-left: 1px solid #e3e6f0;
            border-right: 1px solid #e3e6f0;
            border-bottom: 1px solid #e3e6f0;
            transition: background-color 0.2s ease;
        }

        .dropdown-list .dropdown-item:hover {
            background-color: #f8f9fc;
        }

        /* Notification Styles */
        .dropdown-list {
            width: 350px !important;
            padding: 0;
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
        }

        .dropdown-header {
            background-color: #4e73df;
            border: 1px solid #4e73df;
            padding: 0.75rem 1rem;
            color: white;
            font-weight: 800;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .notification-scroll {
            max-height: 350px;
            overflow-y: auto;
        }

        .dropdown-item {
            white-space: normal;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e3e6f0;
            cursor: pointer;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background-color: #f8f9fc;
        }

        .icon-circle {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-primary {
            background-color: #4e73df !important;
        }

        .bg-success {
            background-color: #1cc88a !important;
        }

        .text-white {
            color: white !important;
        }

        .small {
            font-size: 80%;
            font-weight: 400;
        }

        .text-gray-500 {
            color: #b7b9cc !important;
        }

        .winner-notification {
            background-color: #e8f5e9;
            border-left: 4px solid #1cc88a;
        }

        .winner-notification:hover {
            background-color: #d4edda;
        }

        /* Custom Scrollbar */
        .notification-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .notification-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .notification-scroll::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .notification-scroll::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .new-notification {
            animation: fadeIn 0.3s ease-in-out;
        }

        .unread-notification {
            background-color: #f8f9fc;
        }

        .unread-notification:hover {
            background-color: #eaecf4;
        }

        .badge-primary {
            background-color: #4e73df;
            color: white;
            font-size: 0.75em;
            padding: 0.25em 0.6em;
            border-radius: 10px;
        }

        .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dropdown-item {
            white-space: normal;
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #e3e6f0;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .notification-message {
            margin: 0;
            font-size: 0.85rem;
        }

        .badge-counter {
            position: absolute;
            transform: scale(0.7);
            transform-origin: top right;
            right: 0.25rem;
            margin-top: -0.25rem;
        }

        .dropdown-list {
            min-width: 20rem;
            max-height: 400px;
            overflow-y: auto;
        }

        .fa-money-bill.fa-fw {
            color: #858796;
            /* Moving the color to text instead of background */
        }

        .nav-item .nav-link {
            cursor: pointer;
        }

        .dropdown-toggle::after {
            display: none;
            /* Hide the dropdown arrow if you don't want it */
        }

        .dropdown-item .btn {
            margin-top: 8px;
            width: 100%;
        }

        .dropdown-item .btn i {
            margin-right: 4px;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <ul class="navbar-nav no-bullets">
            <li class="nav-item">
                <div class="text-center d-md-inline">
                    <button class="btn btn-custom " id="sidebarToggle">
                        <i class="fa fa-bars fa-xl"></i>
                    </button>
                </div>

            </li>
        </ul>
        <!-- Topbar Navbar -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown no-arrow mx-1">
                <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell fa-fw"></i>
                    <span class="badge badge-danger badge-counter" id="notificationCounter">0</span>
                </a>
                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="alertsDropdown">
                    <h6 class="dropdown-header">
                        Notifications Center
                    </h6>
                    <div id="notificationList" class="notification-scroll">
                        <!-- Notifications will be inserted here -->
                    </div>
                    <a class="dropdown-item text-center small text-gray-500" href="notification_page.php">Show All Notifications</a>
                </div>
            </li>

            <!-- Nav Item - User Information -->

            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                        <?php echo htmlspecialchars($name); ?>
                    </span>
                    <img class="img-profile rounded-circle" src="<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile Picture">
                </a>
                <!-- Dropdown - User Information -->
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">

                    <a class="dropdown-item" href="user_profile.php">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                        Profile
                    </a>
                    <a class="dropdown-item" href="contact.php">
                        <i class="fas fa-phone fa-sm fa-fw mr-2 text-gray-400"></i>
                        Contact Us
                    </a>
                    <a class="dropdown-item" href="user_logout.php">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>
</body>

</html>
<?php include 'auction_modal.php'; ?>


<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="js/sb-admin-2.min.js"></script>

<!-- Page level plugins -->
<script src="vendor/chart.js/Chart.min.js"></script>

<!-- Page level custom scripts -->
<script src="js/demo/chart-area-demo.js"></script>
<script src="js/demo/chart-pie-demo.js"></script>
<script src="js/demo/chart-bar-demo.js"></script>

<script>
    $(document).ready(function() {
        let lastNotificationCount = 0; // Track the last notification count

        function fetchAndDisplayAllNotifications() {
            $.ajax({
                url: 'user_get_notification.php',
                method: 'GET',
                dataType: 'json',
                success: function(notifications) {
                    const notificationList = $('#notificationList');
                    const counter = $('#notificationCounter');

                    // Update the notification count
                    counter.text(notifications.length || '0');

                    // Clear existing notifications before appending new ones
                    notificationList.empty();

                    // Only update if there are new notifications
                    notifications.forEach(notification => {
                        const timeAgo = new Date(notification.created_at).toLocaleString();
                        const notificationHtml = `
                            <a class="dropdown-item d-flex align-items-center ${notification.is_read === '0' ? 'bg-light' : ''}" 
                               href="${getNotificationLink(notification)}" 
                               onclick="markNotificationRead(${notification.id}, '${notification.notification_type}')">
                                <div class="mr-3">
                                    <div class="icon-circle ${getNotificationClass(notification.notification_type)}">
                                        <i class="fas ${getNotificationIcon(notification.notification_type)} text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">${timeAgo}</div>
                                    <span class="font-weight-bold">${notification.message}</span>
                                </div>
                            </a>
                        `;
                        notificationList.append(notificationHtml);
                    });

                    // Update the last notification count
                    lastNotificationCount = notifications.length;
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching notifications:', error);
                    $('#notificationList').html('<div class="dropdown-item">Error loading notifications</div>');
                }
            });
        }

        // Fetch notifications every 1 second
        setInterval(fetchAndDisplayAllNotifications, 1000);
        fetchAndDisplayAllNotifications(); // Initial fetch
    });

    // Helper functions
    function getNotificationClass(type) {
        switch (type) {
            case 'winner':
                return 'bg-success'; // Example class for winner notifications
            case 'payment_status':
                return 'bg-warning'; // Example class for payment notifications
            case 'order_status':
                return 'bg-info'; // Example class for order status notifications
            case 'announce_winner':
                return 'bg-primary'; // Class for announce winner notifications
            default:
                return 'bg-secondary'; // Default class
        }
    }

    function getNotificationIcon(type) {
        switch (type) {
            case 'winner':
                return 'fa-trophy'; // Example icon for winner notifications
            case 'payment_status':
                return 'fa-money-bill'; // Example icon for payment notifications
            case 'order_status':
                return 'fa-box'; // Example icon for order status notifications
            case 'announce_winner':
                return 'fa-star'; // Icon for announce winner notifications
            default:
                return 'fa-bell'; // Default icon
        }
    }

    function getNotificationLink(notification) {
        // Define the link based on the notification type or content
        switch (notification.notification_type) {
            case 'payment_status':
                return `user_payments.php?id=${notification.id}`; // Example link for payment notifications
            case 'winner':
                return `bid_payment.php?winners_notif_id=${notification.id}`; // Correct link for winner notifications
            case 'order_status':
                return `orders.php?order_id=${notification.order_id}`; // Link for order status notifications
            case 'announce_winner':
                return `event_winners.php?event_id=${notification.registration_id}`; // Link for announce_winner notifications
            default:
                return '#'; // Default link
        }
    }

    function markNotificationRead(notificationId, type) {
        fetch('mark_winner_notification_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `notification_id=${notificationId}&type=${type}`
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'success') {
                    console.log('Notification marked as read');
                    fetchAndDisplayAllNotifications(); // Refresh notifications
                } else {
                    console.error('Failed to mark notification as read:', data);
                }
            })
            .catch(error => console.error('Error:', error));
    }
</script>