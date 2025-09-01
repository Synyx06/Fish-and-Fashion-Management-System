<?php
session_start();
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}
?>

<?php
// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_event'])) {
    $showcase_id = $_POST['showcase_id'];
    $delete_sql = "DELETE FROM showcase WHERE showcase_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $showcase_id);
    $stmt->execute();
    $stmt->close();
    header("Location: sample.php");
    exit();
}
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
    <title>Dashboard</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-color: #eefafd;
            font-family: 'Nunito', sans-serif;
        }

        .delete-form {
            top: 5px;
            right: 5px;
        }

        .delete-button {
            padding: 2px 5px;
        }

        .card {
            transition: transform 0.2s;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .container {
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #4e73df;
        }

        .text-xs {
            font-size: 0.8rem;
        }

        .text-gray-800 {
            color: #343a40;
        }

        .progress {
            height: 1.5rem;
        }

        .progress-bar {
            font-size: 0.9rem;
        }

        /* Media Queries for Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            h1 {
                font-size: 1.5rem;
            }

            .card {
                margin-bottom: 15px;
            }
        }

        /* Chart Container */
        .chart-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .chart-donut {
            border-radius: 10px; /* Rounded corners for the chart container */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
            background-color: #ffffff; /* White background for contrast */
            padding: 20px; /* Padding around the chart */
            border: 1px solid #ddd; /* Light border for better visibility */
        }

        h1 {
            font-size: 1.5rem; /* Adjust font size for better readability */
            margin-bottom: 20px; /* Space below the title */
        }

        canvas {
            margin-left: 80px;
        }

        .divider {
            display: flex;
            align-items: center;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            border-radius: 10px;
        }

        .avatar {
            margin-right: 20px;
        }

        .avatar img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        .welcome-message {
            flex-grow: 1;
        }

        .sales-info {
            text-align: right;
        }

        .sales-info p {
            margin: 0;
        }

        .sales-info span {
            display: block;
            font-size: 0.8em;
            color: #bdc3c7;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>

    <div id="content-wrapper" class="d-sm-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>

           

            <div class="row mr-3 ml-3 justify-content-center">
                <!-- Earnings Card -->
                <?php
                include 'conn.php';

                // Fetch sales report data
                $sql = "SELECT o.order_id, u.name AS customer_name, p.product_name, p.purchased_price, p.price AS selling_price, 
                        o.order_date, SUM(o.quantity) AS total_quantity, SUM(p.price * o.quantity) AS total_price
                        FROM orders o
                        JOIN users u ON o.user_id = u.user_id
                        JOIN products p ON o.product_id = p.product_id
                        WHERE o.status = 'Delivered'
                        GROUP BY o.order_id";

                $result = $conn->query($sql);
                $totalProfit = 0;

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $purchasedPrice = $row['purchased_price'];
                        $totalQuantity = $row['total_quantity'];
                        $sellingPrice = $row['selling_price'];
                        $totalPrice = $row['total_price'];
                        $profit = $totalPrice - ($purchasedPrice * $totalQuantity);
                        $totalProfit += $profit;
                    }
                }
                ?>

<div class="divider mb-3">
    <div class="avatar">
        <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="User Avatar">
    </div>
    <div class="welcome-message">
        <h2>Welcome back
        <?php echo htmlspecialchars($name); ?>!</h2>
    </div>
</div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="sales.php" style="text-decoration: none;">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Shop (Earnings)</div>
                                        <div class='h5 mb-0 font-weight-bold text-gray-800'>₱ <?php echo number_format($totalProfit, 2); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fa-solid fa-money-bill fa-2x text-gray-300 mt-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Highest Bid Card -->
                <?php
                $sql = "SELECT MAX(bid_amount) AS highest_bid FROM bids";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                $highestBid = $row['highest_bid'] ?? 0;
                ?>

                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="auctions.php" style="text-decoration: none;">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Highest Bid</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">₱ <?php echo number_format($highestBid, 2); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fa-solid fa-peso-sign fa-2x text-gray-300 mt-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>


                <!-- Event Cards -->
                <?php
                $result = $conn->query("SELECT showcase.showcase_id AS showcase_id, showcase.title, showcase.date, 
                                         COUNT(registration.registration_id) AS registration_count
                                         FROM showcase
                                         LEFT JOIN registration ON showcase.showcase_id = registration.showcase_id
                                         GROUP BY showcase.showcase_id, showcase.title, showcase.date");

                while ($row = $result->fetch_assoc()) {
                    $showcase_id = $row['showcase_id'];
                    $title = $row['title'];
                    $date = $row['date'];
                    $registration_count = $row['registration_count'];
                ?>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="showcase.php?showcase_id=<?php echo $showcase_id; ?>" style="text-decoration: none;">
                            <div class="card border-left-warning shadow h-100 py-2 position-relative">
                                <form method="POST" action="sample.php" class="position-absolute delete-form">
                                    <input type="hidden" name="showcase_id" value="<?php echo $showcase_id; ?>">
                                    <button type="submit" name="delete_event" class="btn btn-sm btn-danger delete-button" title="Delete">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1"><?php echo $title; ?> Event</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $registration_count; ?> registrations</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fa-solid fa-calendar-days fa-2x text-gray-300 mt-3"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php
                }
                ?>

                <!-- Fetch total and completed reminders from view_reminders -->
                <?php
                $total_reminders_stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks");
                $total_reminders_stmt->execute();
                $total_reminders_result = $total_reminders_stmt->get_result();
                $total_reminders_count = $total_reminders_result->fetch_assoc()['total'];
                $total_reminders_stmt->close();

                $completed_reminders_stmt = $conn->prepare("SELECT COUNT(*) as completed FROM tasks WHERE completed = 1");
                $completed_reminders_stmt->execute();
                $completed_reminders_result = $completed_reminders_stmt->get_result();
                $completed_reminders_count = $completed_reminders_result->fetch_assoc()['completed'];
                $completed_reminders_stmt->close();

                $percentage_completed_reminders = ($total_reminders_count > 0) ? ($completed_reminders_count / $total_reminders_count) * 100 : 0;
                
                // Ensure that the percentage is rounded to two decimal places
$percentage_completed_reminders = round($percentage_completed_reminders, 2);
?>


                <!-- Completed Reminders Donut Chart -->
                <div class="col-xl-6 col-md-12 mb-4">
                    <h1 style="text-align: center; color: #4e73df;">Tasks</h1>
                    <div class="chart-donut pt-4 pb-2" style="height: 300px;">
                        <canvas id="completedRemindersDonutChart"></canvas>
                    </div>
                </div>

                <!-- Order Status Chart -->
                <div class="col-xl-6 col-md-12 mb-4">
                    <h1 style="text-align: center; color: #4e73df;">Order Status</h1>
                    <div class="chart-donut pt-4 pb-2" style="height: 300px;">
                        <canvas id="orderStatusChart" class="mb-3"></canvas>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var ctx = document.getElementById('completedRemindersDonutChart').getContext('2d');
                        var completedRemindersCount = <?php echo $completed_reminders_count; ?>;
                        var totalRemindersCount = <?php echo $total_reminders_count; ?>;
                        var pendingRemindersCount = totalRemindersCount - completedRemindersCount;

                        var completedPercentage = <?php echo $percentage_completed_reminders; ?>;

                        var completedRemindersDonutChart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Completed', 'Pending'],
                                datasets: [{
                                    data: [completedRemindersCount, pendingRemindersCount],
                                    backgroundColor: ['#0302fc', '#fe0002'],
                                }]
                            },
                            options: {
                                responsive: true,
                                cutoutPercentage: 80,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        align: 'end',
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(tooltipItem) {
                                                return tooltipItem.label + ': ' + tooltipItem.raw;
                                            }
                                        }
                                    }
                                }
                            },
                            plugins: [{
                                beforeDraw: function(chart) {
                                    var width = chart.width,
                                        height = chart.height,
                                        ctx = chart.ctx;

                                    ctx.restore();
                                    var fontSize = (height / 114).toFixed(2);
                                    ctx.font = fontSize + "em Nunito";
                                    ctx.textBaseline = "middle";

                                    var text = completedPercentage + '%';
                                    var marginX = 10;
                                    var marginY = -10;

                                    var textX = Math.round((width - ctx.measureText(text).width) / 2) + marginX;
                                    var textY = height / 2 + marginY;

                                    ctx.fillStyle = '#000';
                                    ctx.fillText(text, textX, textY);
                                    ctx.save();
                                }
                            }]
                        });
                    });
                </script>

            <?php
                    $fetch_orders_query = "SELECT status, COUNT(*) as count 
                            FROM orders     
                            GROUP BY status";

                    $fetch_orders_result = mysqli_query($conn, $fetch_orders_query);

                    $status_counts = [
                        'Pending' => 0,
                        'Accepted' => 0,
                        'Delivered' => 0,
                        'Cancelled' => 0,
                    ];

                    if (mysqli_num_rows($fetch_orders_result) > 0) {
                        while ($row = mysqli_fetch_assoc($fetch_orders_result)) {
                            $status_counts[$row['status']] = $row['count'];
                        }
                    }
                    mysqli_close($conn);
                    ?>
                   

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var ctxOrderStatus = document.getElementById('orderStatusChart').getContext('2d');
                            var orderStatusChart = new Chart(ctxOrderStatus, {
                                type: 'pie',
                                data: {
                                    labels: ['Pending', 'Accepted', 'Delivered', 'Cancelled'],
                                    datasets: [{
                                        data: [
                                            <?php echo $status_counts['Pending']; ?>,
                                            <?php echo $status_counts['Accepted']; ?>,
                                            <?php echo $status_counts['Delivered']; ?>,
                                            <?php echo $status_counts['Cancelled']; ?>
                                        ],
                                        backgroundColor: ['#03045e', '#0302fc', '#90e0ef', '#fe0002']
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        legend: {
                                            position: 'bottom',
                                            align: 'end',
                                            labels: {
                                                font: {
                                                    size: 12,
                                                    weight: 'bold'
                                                }
                                            }
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(tooltipItem) {
                                                    return tooltipItem.label + ': ' + tooltipItem.raw;
                                                }
                                            }
                                        }
                                    }
                                }
                            });
                        });
                    </script>
                   
        </div>
        <?php include 'footer.php'; ?>
    </div>

    <!-- Session Timeout Modal -->
    <div class="modal fade" id="sessionTimeoutModal" tabindex="-1" role="dialog" aria-labelledby="sessionTimeoutModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sessionTimeoutModalLabel">Session Timeout</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Your session is about to expire in <span id="countdown">30</span> seconds. Do you want to continue?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="cancelLogout()">Cancel</button>
                    <a href="log_out.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let countdownValue = 30;
        let countdownInterval;

        function startCountdown() {
            countdownInterval = setInterval(function() {
                document.getElementById('countdown').innerText = countdownValue;
                countdownValue--;

                if (countdownValue < 0) {
                    window.location.href = 'log_in.php';
                }
            }, 1000);
        }

        function cancelLogout() {
            clearInterval(countdownInterval);
            countdownValue = 30;
            $('#sessionTimeoutModal').modal('hide');
        }

        $('#sessionTimeoutModal').on('shown.bs.modal', function() {
            startCountdown();
        });

        $('#sessionTimeoutModal').on('hidden.bs.modal', function() {
            cancelLogout();
        });
    </script>

    <script>
        let idleTime = 0;
        const idleTimeLimit = 5000;

        function resetIdleTime() {
            idleTime = 0;
        }

        function incrementIdleTime() {
            idleTime++;

            if (idleTime >= idleTimeLimit) {
                $('#sessionTimeoutModal').modal('show');
            }
        }

        function cancelLogout() {
            resetIdleTime();
            $('#sessionTimeoutModal').modal('hide');
        }

        document.addEventListener('mousemove', resetIdleTime);
        document.addEventListener('keydown', resetIdleTime);
        setInterval(incrementIdleTime, 1000);
    </script>

    <script>
        function fetchReminders() {
            $.ajax({
                url: 'fetch_reminders.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    response.forEach(reminder => {
                        Swal.fire({
                            icon: 'info',
                            title: 'Upcoming Task',
                            text: `Task: ${reminder.task_name} for Tank ${reminder.tank_id} is due soon.`,
                            confirmButtonText: 'OK'
                        });
                    });
                }
            });
        }

        $(document).ready(function() {
            fetchReminders();
        });
    </script>


</body>

</html>