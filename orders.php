<?php
include 'conn.php'; // Include your database connection file
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user_id from session
$user_id = $_SESSION['user_id'];

// Handle order received action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $update_query = "UPDATE orders SET status = 'Received' WHERE order_id = $order_id";
    if (mysqli_query($conn, $update_query)) {
        // Redirect to the same page after updating
        header("Location: my_orders.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

// Add pagination
$results_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $results_per_page;

// Modify the query to include pagination
$fetch_orders_query = "SELECT orders.*, products.image, products.product_name, users.delivery_address, users.phone_number, users.barangay, users.block_and_lot, users.zip_code, users.subdivision 
                      FROM orders 
                      JOIN products ON orders.product_id = products.product_id
                      JOIN users ON orders.user_id = users.user_id
                      WHERE orders.user_id = $user_id
                      ORDER BY orders.order_id DESC
                      LIMIT $offset, $results_per_page";

// Get total number of orders for pagination
$total_query = "SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id";
$total_result = mysqli_query($conn, $total_query);
$total_orders = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_orders / $results_per_page);

$fetch_orders_result = mysqli_query($conn, $fetch_orders_query);

if (mysqli_num_rows($fetch_orders_result) > 0) {
    $orders = mysqli_fetch_all($fetch_orders_result, MYSQLI_ASSOC);
} else {
    $orders = [];
}

// Calculate summary statistics
$pending_count = 0;
$accepted_count = 0;
$delivered_count = 0;
$total_spent = 0;

$summary_query = "SELECT 
                    COUNT(CASE WHEN status = 'Pending' THEN 1 END) as pending_count,
                    COUNT(CASE WHEN status = 'Accepted' THEN 1 END) as accepted_count,
                    COUNT(CASE WHEN status = 'Delivered' THEN 1 END) as delivered_count,
                    SUM(total_price) as total_spent
                 FROM orders 
                 WHERE user_id = $user_id";

$summary_result = mysqli_query($conn, $summary_query);
$summary = mysqli_fetch_assoc($summary_result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-weight: 600;
            position: relative;
            padding-bottom: 15px;
        }

        h1:after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: #3498db;
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        th {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f8f9fa;
            transition: background-color 0.3s ease;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 2px;
        }

        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: #e74c3c;
            border-color: #e74c3c;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            border-color: #c0392b;
            transform: translateY(-1px);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background-color: #ffeaa7;
            color: #d35400;
        }

        .status-accepted {
            background-color: #81ecec;
            color: #00b894;
        }

        .status-delivered {
            background-color: #a8e6cf;
            color: #27ae60;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 25px;
            border-radius: 12px;
            width: 80%;
            max-width: 600px;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #666;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #000;
        }

        @media (max-width: 768px) {
            .container {
                margin: 1rem;
                padding: 15px;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            th, td {
                padding: 10px;
            }

            .product-image {
                width: 60px;
                height: 60px;
            }
        }

        /* Add these new styles */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }

        .summary-card h3 {
            font-size: 2rem;
            margin: 10px 0;
            color: #2c3e50;
        }

        .summary-card p {
            color: #7f8c8d;
            margin: 0;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .pagination a, .pagination span {
            padding: 8px 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            color: #2c3e50;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background: #f8f9fa;
        }

        .pagination .active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .order-details-btn {
            background: none;
            border: none;
            color: #3498db;
            cursor: pointer;
            padding: 0;
            font-size: 1.2rem;
        }

        .order-details-btn:hover {
            color: #2980b9;
        }

        .table-responsive {
            overflow-x: auto;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'user_navbar.php'; ?>
            <div class="container">
                <h1>My Orders</h1>

                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="summary-card">
                        <p>Pending Orders</p>
                        <h3><?php echo $summary['pending_count']; ?></h3>
                    </div>
                    <div class="summary-card">
                        <p>Accepted Orders</p>
                        <h3><?php echo $summary['accepted_count']; ?></h3>
                    </div>
                    <div class="summary-card">
                        <p>Delivered Orders</p>
                        <h3><?php echo $summary['delivered_count']; ?></h3>
                    </div>
                    <div class="summary-card">
                        <p>Total Spent</p>
                        <h3>₱<?php echo number_format($summary['total_spent'], 2); ?></h3>
                    </div>
                </div>

                <?php if (!empty($orders)) : ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order) : ?>
                                    <tr>
                                        <td>#<?php echo $order['order_id']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 15px;">
                                                <img src="uploads/<?php echo $order['image']; ?>" alt="<?php echo $order['product_name']; ?>" class="product-image">
                                                <span style="font-weight: 500;"><?php echo $order['product_name']; ?></span>
                                            </div>
                                        </td>
                                        <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info btn-sm" onclick="openOrderDetails(<?php echo htmlspecialchars(json_encode($order), ENT_QUOTES, 'UTF-8'); ?>)">
                                                    <i class="fas fa-eye"></i> Details
                                                </button>
                                                <?php 
                                                // Calculate the time difference
                                                $orderDateTime = new DateTime($order['order_date']);
                                                $currentDateTime = new DateTime();
                                                $timeDiff = $currentDateTime->getTimestamp() - $orderDateTime->getTimestamp();
                                                $hoursDiff = $timeDiff / 3600; // Convert seconds to hours
                                                ?>
                                                <?php if ($order['status'] === 'Pending' && $hoursDiff < 2) : ?>
                                                    <a href="edit_order.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($order['status'] === 'Pending') : ?>
                                                    <form method="post" action="cancel_order.php" style="display:inline;" id="cancelForm_<?php echo $order['order_id']; ?>">
                                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmCancel(<?php echo $order['order_id']; ?>)">Cancel Order</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination">
                        <?php if ($total_pages > 1): ?>
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo ($page - 1); ?>">&laquo; Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="active"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo ($page + 1); ?>">Next &raquo;</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php else : ?>
                    <p>No orders found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="orderDetailsModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeOrderDetailsModal()">&times;</span>
            <h2>Order Details</h2>
            <div id="orderDetailsContent"></div>
        </div>
    </div>

    <script>
    function openOrderDetails(order) {
        const modal = document.getElementById('orderDetailsModal');
        const content = document.getElementById('orderDetailsContent');
        
        let detailsHtml = `
            <div class="order-details">
                <p><strong>Order ID:</strong> #${order.order_id}</p>
                <p><strong>Order Date:</strong> ${new Date(order.order_date).toLocaleDateString()}</p>
                <p><strong>Product:</strong> ${order.product_name}</p>
                <p><strong>Quantity:</strong> ${order.quantity}</p>
                <p><strong>Total Price:</strong> ₱${parseFloat(order.total_price).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                <p><strong>Delivery Address:</strong> ${order.delivery_address}, ${order.barangay}, ${order.block_and_lot}, ${order.zip_code}, ${order.subdivision}</p>
                <p><strong>Phone Number:</strong> ${order.phone_number}</p>
                <p><strong>Payment Method:</strong> ${order.payment_method}</p>
                <p><strong>Status:</strong> <span class="status-badge status-${order.status.toLowerCase()}">${order.status}</span></p>
            </div>
        `;

        if (order.status === 'Delivered') {
            detailsHtml += `
                <div class="mt-3">
                    <button class="btn btn-info btn-sm" onclick="showProofOfDelivery('${order.proof_of_delivery}')">
                        <i class="fas fa-image"></i> View Proof of Delivery
                    </button>
                    <a href="receipt.php?order_id=${order.order_id}" class="btn btn-info btn-sm" target="_blank">
                        <i class="fas fa-receipt"></i> View Receipt
                    </a>
                </div>
            `;
        }

        content.innerHTML = detailsHtml;
        modal.style.display = 'block';
    }

    function closeOrderDetailsModal() {
        document.getElementById('orderDetailsModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('orderDetailsModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

    function showProofOfDelivery(proofUrl) {
        window.open(proofUrl); // Open proof URL in a new window
    }

    function confirmCancel(orderId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to cancel this order? Please provide a reason.",
            icon: 'warning',
            input: 'select',
            inputOptions: {
                'Change of mind': 'Change of mind',
                'Incorrect Item Ordered': 'Incorrect Item Ordered',
                'Found a Better Price Elsewhere': 'Found a Better Price Elsewhere',
                '4': 'Other'
            },
            inputPlaceholder: 'Select a reason',
            showCancelButton: true,
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'No, keep it'
        }).then((result) => {
            if (result.isConfirmed) {
                // Get the selected reason
                var reason = result.value;
                // Submit the form with the selected reason
                var form = document.getElementById('cancelForm_' + orderId);
                var hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'cancel_reason';
                hiddenInput.value = reason;
                form.appendChild(hiddenInput);
                form.submit(); // Submit the form
            }
        });
    }
    </script>
</body>

</html>

<?php
mysqli_close($conn);
?>