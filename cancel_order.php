<?php
include 'conn.php'; // Include your database connection file
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Check if order_id is set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $cancel_reason = isset($_POST['cancel_reason']) ? $_POST['cancel_reason'] : 'No reason provided';

    // Update the order status to 'Cancelled'
    $update_query = "UPDATE orders SET status = 'Cancelled' WHERE order_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        // Insert notification into place_order_notif
        $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session
        $notification_message = "Order ID $order_id has been cancelled due to: $cancel_reason.";
        $insert_notification_query = "INSERT INTO place_order_notif (order_id, user_id, notification_message, notification_type, created_at) VALUES (?, ?, ?, 'order_cancelled', NOW())";
        $notif_stmt = $conn->prepare($insert_notification_query);
        $notif_stmt->bind_param("iis", $order_id, $user_id, $notification_message);
        $notif_stmt->execute();
        $notif_stmt->close();

        // Redirect to the orders page after updating
        header("Location: orders.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <style>

    </style>
    <!-- Include SweetAlert2 CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- Button to trigger the cancellation -->
    <button id="cancelOrderBtn" class="btn btn-danger">Cancel Order</button>

    <script>
        document.getElementById('cancelOrderBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to cancel this order? Please provide a reason.",
                icon: 'warning',
                input: 'select',
                inputOptions: {
                    '1': 'Shipping Address Issue',
                    '2': 'Item is out of stock',
                    '3': 'Order Mistake (Incorrect Details)',
                    '4': 'Other'
                },
                inputPlaceholder: 'Select a reason',
                showCancelButton: true,
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    // If the user confirms, you can proceed with the cancellation
                    var reason = result.value; // Get the selected reason
                    // Here you can make an AJAX call to cancel the order
                    console.log('Order cancelled for reason:', reason);
                    // Optionally, redirect or update the UI
                }
            });
        });
    </script>
</body>

</html>