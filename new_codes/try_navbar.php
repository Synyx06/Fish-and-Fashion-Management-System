<?php


include 'conn.php'; // Include your database connection


$name = "Fins"; // Default value for name

// Check if the admin_id is set in the session
if (isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];

    // Fetch the admin's name from the database
    $sql = "SELECT name,profile_picture FROM admin WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($name, $profile_picture);
    $stmt->fetch();
    $stmt->close(); // Close the statement
}
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .body {
            margin: 5px;
        }

        .navbar {
            border-radius: 10px;
            margin: 10px;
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
            background-color: #4e73df!important;
        }

        .notification-item {
            transition: background-color 0.3s;
            text-decoration: none !important;
        }

        .notification-item:hover {
            background-color: #f8f9fc;
        }

        .new-notification {
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <ul class="navbar-nav no-bullets">
            <li class="nav-item">
                <div class="text-center d-md-inline">
                    <button class="btn btn-custom mb-2" id="sidebarToggle">
                        <i class="fa fa-bars fa-xl"></i>
                    </button>
                </div>

            </li>
        </ul>
        <ul class="navbar-nav ml-auto">



            <li class="nav-item dropdown no-arrow mx-1">
                <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-bell fa-lg" style="color:#495054;"></i>
                    <!-- Counter - Messages -->
                    <span class="badge badge-danger badge-counter">0</span>
                </a>
                <!-- Dropdown - Messages -->
                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                    <h6 class="dropdown-header notification-scroll">
                        Notifications
                    </h6>
                    <div id="notification-list">
                        <!-- Notifications will be loaded here -->
                    </div>
                    <a class="dropdown-item text-center small text-gray-500" href="admin_notification_page.php">Show All Notifications</a>
                </div>
            </li>

            <!-- Topbar Navbar -->

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 medium">
                        <?php echo htmlspecialchars($name); ?>
                    </span>
                    <img class="img-profile rounded-circle" src="<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile Picture">
                </a>
                <!-- Dropdown - User Information -->
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">

                    <a class="dropdown-item" href="profile.php">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                        Profile
                    </a>
                   
                    <a class="dropdown-item" href="#" id="logoutBtn" data-toggle="modal" data-target="#logoutModal">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Logout
                    </a>
                
                </div>
            </li>

        </ul>
    </nav>
    
        <!-- Logout Confirmation Modal -->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to logout?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmLogoutBtn" class="btn btn-danger">Logout</button>
                    </div>
                </div>
            </div>
        </div>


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

            <!-- Bootstrap JS and dependencies -->


            <script>
            // Show modal when logout button is clicked
            document.getElementById('logoutBtn').addEventListener('click', function (event) {
                event.preventDefault();
                $('#logoutModal').modal('show');
            });

            // Redirect to logout.php when confirm logout button is clicked
            document.getElementById('confirmLogoutBtn').addEventListener('click', function () {
                window.location.href = 'log_out.php';
            });
        </script>

    <script>
    // Request permission for notifications
    if (Notification.permission !== 'granted') {
        Notification.requestPermission();
    }

    function fetchAdminNotifications() {
        fetch('get_notifications.php')
            .then(response => response.json())
            .then(data => {
                const notificationList = document.getElementById('notification-list');
                const counter = document.querySelector('.badge-counter');
                
                // Update notification counter
                counter.textContent = data.length || '0';
                
                // Clear existing notifications
                notificationList.innerHTML = '';
                
                if (data.length === 0) {
                    notificationList.innerHTML = '<div class="dropdown-item text-center">No new notifications</div>';
                    return;
                }
                
                // Add new notifications
                data.forEach(notification => {
                    const timeAgo = new Date(notification.time).toLocaleString();
                    const notificationHtml = `
                        <a class="dropdown-item d-flex align-items-center notification-item" 
                           href="${getAdminNotificationLink(notification)}"
                           onclick="markNotificationRead(${notification.id}, '${notification.type}')">
                            <div class="mr-3">
                                <div class="icon-circle ${getNotificationClass(notification.type)}">
                                    <i class="fas ${getNotificationIcon(notification.type)} text-white"></i>
                                </div>
                            </div>
                            <div>
                                <div class="small text-gray-500">${timeAgo}</div>
                                <span class="font-weight-bold">${notification.message}</span>
                            </div>
                        </a>
                    `;
                    notificationList.innerHTML += notificationHtml;

                    // Show browser notification
                    showBrowserNotification(notification.message, timeAgo);
                });
            })
            .catch(error => console.error('Error:', error));
    }

    function showBrowserNotification(message, timeAgo) {
        if (Notification.permission === 'granted') {
            new Notification('New Notification', {
                body: `${message} - ${timeAgo}`,
                icon: 'path/to/icon.png' // Optional: specify an icon
            });
        }
    }

    function markNotificationRead(notificationId, type) {
        fetch('mark_notification_read.php', {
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
                fetchAdminNotifications(); // Refresh the notifications
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function getNotificationClass(type) {
        return type === 'admin_registration' ? 'bg-success' : 'bg-warning';
    }

    function getNotificationIcon(type) {
        return type === 'admin_registration' ? 'fa-calendar-check' : 'fa-gavel';
    }

    function getAdminNotificationLink(notification) {
        if (notification.type === 'admin_registration') {
            return 'event_entries.php?showcase_id=' + notification.showcase_id;
        } else if (notification.type === 'payment_notification') {
            return 'payment.php?payment_id=' + notification.id;
        } else if (notification.type === 'order_notification') {
            return 'admin_orders.php?order_id=' + notification.order_id;
        } else {
            return 'view_bids.php?id=' + notification.auctions_id;
        }
    }

    // Fetch notifications every 5 seconds
    setInterval(fetchAdminNotifications, 10000);

    // Initial fetch
    fetchAdminNotifications();
</script>

</html>