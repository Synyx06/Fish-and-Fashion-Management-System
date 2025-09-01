<?php
include 'conn.php';

if (isset($_GET["order_id"])) {
    $order_id = $_GET["order_id"];

    // Update order received status
    $update_query = "UPDATE orders SET order_received = 1 WHERE order_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        $message = "Order marked as received successfully.";
        $alertType = "success";
    } else {
        $message = "Error updating order received status: " . $stmt->error;
        $alertType = "error";
    }

    $stmt->close();
    $conn->close();
} else {
    $message = "Invalid request.";
    $alertType = "error";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Order Status</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            title: "<?php echo $alertType === 'success' ? 'Success!' : 'Error!'; ?>",
            text: "<?php echo $message; ?>",
            icon: "<?php echo $alertType; ?>",
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'orders.php';
            }
        });
    </script>
</body>

</html>
