<?php
include 'conn.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];

// Set the number of results per page
$results_per_page = 10; // Change this to the desired number of results per page
// Find out the number of results stored in database
$sql = "SELECT COUNT(order_id) AS total FROM orders";
$result_count = $conn->query($sql);
$row_count = $result_count->fetch_assoc();
$total_results = $row_count['total'];

// Determine the total number of pages available
$total_pages = ceil($total_results / $results_per_page);

// Determine which page number visitor is currently on
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, min($total_pages, $page)); // Ensure page is within range

// Calculate the starting limit for the results on the current page
$start_limit = ($page - 1) * $results_per_page;

// Initialize counters for order status
$pending_count = 0;
$accepted_count = 0;
$delivered_count = 0;
$cancelled_count = 0;
$total_profit = 0;

// First, count all orders by status without pagination
$count_sql = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$count_result = $conn->query($count_sql);

while ($count_row = $count_result->fetch_assoc()) {
    if ($count_row["status"] == "Pending") {
        $pending_count = $count_row["count"];
    } elseif ($count_row["status"] == "Accepted") {
        $accepted_count = $count_row["count"];
    } elseif ($count_row["status"] == "Delivered") {
        $delivered_count = $count_row["count"];
    } elseif ($count_row["status"] == "Cancelled") {
        $cancelled_count = $count_row["count"];
    }
}

// Add a new SQL query to get the overall counts
$overall_count_sql = "SELECT COUNT(*) as total FROM orders";
$overall_count_result = $conn->query($overall_count_sql);
$overall_count_row = $overall_count_result->fetch_assoc();
$total_orders = $overall_count_row['total'];

// Add a new SQL query to calculate overall profit
$profit_sql = "SELECT SUM((orders.total_price - products.purchased_price) * orders.quantity) AS total_profit FROM orders 
               JOIN products ON orders.product_name = products.product_name";
$profit_result = $conn->query($profit_sql);
$profit_row = $profit_result->fetch_assoc();
$total_profit = $profit_row['total_profit'] ? $profit_row['total_profit'] : 0; // Handle null case

// Now, fetch the orders with pagination
$sql = "SELECT orders.order_id, orders.user_id, orders.product_name, orders.order_date, orders.status, orders.order_received, 
        users.name, users.delivery_address, users.phone_number, orders.proof_of_delivery, orders.payment_method, orders.quantity, orders.total_price,
        products.image, products.purchased_price
        FROM orders 
        JOIN users ON orders.user_id = users.user_id 
        JOIN products ON orders.product_name = products.product_name 
        ORDER BY orders.order_id DESC 
        LIMIT $start_limit, $results_per_page";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>View Orders</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;

        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 15px;
            text-align: left;
            
        }

        .table th {
            background-color: #007bff;
            color: white;
        }

        .table tr:hover {
            background-color: #f1f1f1;
        }

        .order-divider {
            border: none;
            padding: 15px;
            margin: 10px; /* Add margin for spacing */
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            flex: 1 1 calc(30% - 20px); /* Set width to 30% with margin adjustment */
            max-width: 30%; /* Ensure it doesn't exceed 30% */
        }
        .order-divider:hover {
            transform: scale(1.02);
        }
        .btn {
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #0056b3;
        }

        .receiptmodal {
            height: 100px;
            width: 200px;
        }

        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1000; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.7); /* Black w/ opacity */
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; /* 5% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 90%; /* Could be more or less, depending on screen size */
            max-width: 600px; /* Set a max width for larger screens */
            max-height: 80vh; /* Set a max height for the modal */
            overflow-y: auto; /* Enable vertical scrolling */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); /* Shadow for depth */
        }

        .card-header {
            color: #7f8c8d;
            margin: 0;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Add styles for pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        .pagination a {
            padding: 10px 15px;
            margin: 0 5px;
            border: 1px solid #007bff;
            color: #007bff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .pagination a:hover {
            background-color: #007bff;
            color: white;
        }
        .pagination a.active {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
        }
    </style>
    <script>
        function showProofOfDelivery(proofUrl) {
            window.open(proofUrl); // Open proof URL in a new window
        }
    </script>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div>
                <h2>View Orders</h2>
                <div class="container mt-4">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card text-white bg-warning mb-3" style="max-width: 18rem;">
                                <div class="card-header" style="color: #7f8c8d;">Pending Orders</div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $pending_count; ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
                                <div class="card-header" style="color: #7f8c8d;">Accepted Orders</div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $accepted_count; ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-info mb-3" style="max-width: 18rem;">
                                <div class="card-header" style="color: #7f8c8d;">Delivered Orders</div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $delivered_count; ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
                                <div class="card-header" style="color: #7f8c8d;">Total Profit</div>
                                <div class="card-body">
                                    <h5 class="card-title">₱<?php echo number_format($total_profit, 2); ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-container">
                    <?php
                    if ($result->num_rows > 0) {
                        echo "<table class='table'>";
                        echo "<tr><th>Order ID</th><th>Name</th><th>Product Name</th><th>Quantity</th><th>Payment Method</th><th>Status</th><th>Total Price</th><th>Receipt</th></tr>";
                        $result->data_seek(0); // Reset result pointer
                        while ($row = $result->fetch_assoc()) {
                            // Calculate total price including delivery fee
                            $totalPriceWithDelivery = $row["total_price"] + 200; // Adding delivery fee

                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row["order_id"]) . "</td>"; // Display Order ID
                            echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                            echo "<td><a href='order_details.php?order_id=" . htmlspecialchars($row["order_id"]) . "'>" . htmlspecialchars($row["product_name"]) . "</a></td>"; // Link to order details
                            echo "<td>" . htmlspecialchars($row["quantity"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["payment_method"]) . "</td>";
                            echo "<td>";

                            // Improved status display with Bootstrap badges
                            if ($row["order_received"] == 1) {
                                echo "<span class='badge bg-success'>Order Received</span>";
                            } elseif ($row["status"] == "Pending") {
                                echo "<span class='badge bg-warning text-dark'>Pending</span>";
                            } elseif ($row["status"] == "Accepted") {
                                echo "<span class='badge bg-info'>Accepted</span>";
                            } elseif ($row["status"] == "Delivered") {
                                echo "<span class='badge bg-primary'>Delivered</span>";
                            } elseif ($row["status"] == "Cancelled") {
                                echo "<span class='badge bg-danger'>Cancelled</span>";
                            }

                            echo "</td>"; // Close status column
                            echo "<td>₱" . number_format($totalPriceWithDelivery, 2) . "</td>";
                            echo "<td><button class='btn btn-info' onclick='openReceiptModal(" . $row["order_id"] . ")'>View Receipt</button></td>"; // Link to the receipt
                            echo "</tr>"; // Close order-divider
                        }
                        echo "</table>";
                    } else {
                        echo "<p class='no-orders'>No orders found.</p>";
                    }
                    ?>
                </div>

                <!-- Add Pagination Controls -->
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="<?php echo ($i === $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Receipt -->
    <div id="receiptModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeReceiptModal()">&times;</span>
            <div id="modalBody">
                <!-- Receipt content will be loaded here -->
            </div>
            <button class="btn btn-success" onclick="printReceipt()" style="margin-top: 20px;">Print Receipt</button>
        </div>
    </div>

    <script>
        function showProofOfDelivery(proofUrl) {
            window.open(proofUrl); // Open proof URL in a new window
        }

        function openReceiptModal(orderId) {
            // Fetch the receipt content via AJAX
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'receipt.php?order_id=' + orderId, true);
            xhr.onload = function () {
                if (this.status === 200) {
                    document.getElementById('modalBody').innerHTML = this.responseText;
                    document.getElementById('receiptModal').style.display = 'block';
                }
            };
            xhr.send();
        }

        function closeReceiptModal() {
            document.getElementById('receiptModal').style.display = 'none';
        }

        // Close the modal when clicking outside of it
        window.onclick = function (event) {
            const modal = document.getElementById('receiptModal');
            if (event.target == modal) {
                closeReceiptModal();
            }
        }

        function printReceipt() {
            const modalContent = document.getElementById('modalBody').innerHTML;
            const originalContent = document.body.innerHTML; // Store the original content
            document.body.innerHTML = modalContent; // Replace body content with modal content
            window.print(); // Trigger the print dialog
            document.body.innerHTML = originalContent; // Restore original content after printing
        }
    </script>
</body>

</html>