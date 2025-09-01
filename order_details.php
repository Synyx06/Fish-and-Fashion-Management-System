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

// Get the order ID from the query string
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Query to fetch order details along with user information
$sql = "SELECT orders.*, users.block_and_lot, users.barangay, users.zip_code, users.subdivision 
        FROM orders 
        JOIN users ON orders.user_id = users.user_id 
        WHERE orders.order_id = $order_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $order = $result->fetch_assoc();
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="path/to/bootstrap.css"> <!-- Include Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"> <!-- SweetAlert CSS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- SweetAlert JS -->
        <title>Order Details</title>
        <script>
            function updateStatus(orderId) {
                var status = document.getElementById('status').value;

                // Check if the status is being changed to 'Cancelled'
                if (status === 'Cancelled') {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to cancel this order? Please provide a reason.",
                        icon: 'warning',
                        input: 'select',
                        inputOptions: {
                            '1': 'Shipping Address Issue',
                            '2': 'Item is out of stock',
                            '3': 'Delivery Address Unserviceable',
                            '4': 'Other'
                        },
                        inputPlaceholder: 'Select a reason',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, cancel it!',
                        cancelButtonText: 'No, keep it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // If the user confirms, send the request to update the status
                            var reason = result.value; // Get the selected reason
                            var xhr = new XMLHttpRequest();
                            xhr.open("POST", "update_status.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === 4) {
                                    var response = JSON.parse(xhr.responseText);
                                    if (xhr.status === 200 && response.success) {
                                        Swal.fire({
                                            title: 'Cancelled!',
                                            text: 'Your order has been cancelled.',
                                            icon: 'success'
                                        }).then(() => {
                                            location.reload(); // Refresh the page to see the updated status
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'Failed to update status.',
                                            icon: 'error'
                                        });
                                    }
                                }
                            };
                            xhr.send("order_id=" + orderId + "&status=" + encodeURIComponent(status) + "&reason=" + encodeURIComponent(reason));
                        } else {
                            // If the user cancels, reset the status dropdown to the previous value
                            document.getElementById('status').value = 'Pending'; // or whatever the previous status was
                        }
                    });
                } else {
                    // If not cancelling, proceed with the status update as usual
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "update_status.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4) {
                            var response = JSON.parse(xhr.responseText);
                            if (xhr.status === 200 && response.success) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: 'Status updated successfully.',
                                    icon: 'success'
                                }).then(() => {
                                    location.reload(); // Refresh the page to see the updated status
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Failed to update status.',
                                    icon: 'error'
                                });
                            }
                        }
                    };
                    xhr.send("order_id=" + orderId + "&status=" + encodeURIComponent(status));
                }

                // Show or hide the upload proof form based on the selected status
                var proofForm = document.getElementById('proofForm');
                if (status === 'Delivered') {
                    proofForm.style.display = 'block'; // Show the form
                } else {
                    proofForm.style.display = 'none'; // Hide the form
                }
            }
        </script>
    </head>

    <body>
        <?php include 'sidebar.html'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'navbar.php'; ?>
                <div class="container mt-5">
                <a href="admin_orders.php" class="btn btn-primary">
                    <i class="fa-solid fa-arrow-left"></i></a> <span>
                    Back to Orders
                </span>
                    <h2>Order Details</h2>
                    <div class="card">
                        <div class="card-body">
                            <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['order_id']); ?></p>
                            <p><strong>Product Name:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>
                            <p><strong>Quantity:</strong> <?php echo htmlspecialchars($order['quantity']); ?></p>
                            <p><strong>Total Price:</strong> ₱<?php echo htmlspecialchars($order['total_price']); ?></p>
                            <p><strong>Block and Lot:</strong> <?php echo isset($order['block_and_lot']) ? htmlspecialchars($order['block_and_lot']) : 'N/A'; ?></p>
                            <p><strong>Barangay:</strong> <?php echo isset($order['barangay']) ? htmlspecialchars($order['barangay']) : 'N/A'; ?></p>
                            <p><strong>Zip Code:</strong> <?php echo isset($order['zip_code']) ? htmlspecialchars($order['zip_code']) : 'N/A'; ?></p>
                            <p><strong>Subdivision:</strong> <?php echo isset($order['subdivision']) ? htmlspecialchars($order['subdivision']) : 'N/A'; ?></p>

                            <!-- Form to change status -->
                            <form method="POST" action="update_status.php">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Change Status:</label>
                                    <select name="status" id="status" class="form-select" onchange="updateStatus(<?php echo htmlspecialchars($order['order_id']); ?>)" <?php echo !empty($order['proof_of_delivery']) || $order['status'] == 'Cancelled' ? 'disabled' : ''; ?>>
                                        <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Accepted" <?php echo ($order['status'] == 'Accepted') ? 'selected' : ''; ?>>Accepted</option>
                                        <option value="Delivered" <?php echo ($order['status'] == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['order_id']); ?>">
                            </form>

                            <!-- Form to upload proof of delivery -->
                            <div id="proofForm" style="display: <?php echo ($order['status'] == 'Delivered') ? 'block' : 'none'; ?>;">
                                <?php if (!empty($order['proof_of_delivery'])): ?>
                                    <p>Proof of Delivery Uploaded: <a href="<?php echo htmlspecialchars($order['proof_of_delivery']); ?>" target="_blank">View Proof</a></p>
                                <?php else: ?>
                                    <form method="POST" action="upload_proof.php" enctype="multipart/form-data">
                                        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['order_id']); ?>">
                                        <div class="mb-3">
                                            <label for="proof_of_delivery" class="form-label">Upload Proof of Delivery:</label>
                                            <input type="file" name="proof_of_delivery" id="proof_of_delivery" class="form-control" required>
                                        </div>
                                        <button type="submit" class="btn btn-success">Upload Proof</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>

    </html>
<?php
} else {
    echo "Order not found.";
}
?>