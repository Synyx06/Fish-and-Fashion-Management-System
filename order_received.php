<?php
include 'conn.php'; // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["order_id"])) {
    $order_id = $_POST["order_id"];
    
    // Check if proof_of_delivery exists in the orders table
    $query = "SELECT proof_of_delivery FROM orders WHERE order_id = ?";
    $stmt = $conn->prepare($query); // Use $conn instead of $pdo
    $stmt->bind_param("i", $order_id); // Bind the parameter
    $stmt->execute();
    $stmt->bind_result($proof_of_delivery); // Bind the result
    $stmt->fetch(); // Fetch the result
    $stmt->close(); // Close the statement

    // Determine if proof_of_delivery exists
    $proofExists = !empty($proof_of_delivery); // Check if proof_of_delivery is not empty

    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Confirm Order Received</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <script>
            // Check if proof_of_delivery exists
            var proofExists = <?php echo json_encode($proofExists); ?>; // Pass the PHP variable to JavaScript
            var message = proofExists ? 'You want to mark this order as received?' : 'You want to mark this order as received even with no proof of delivery?';

            Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, mark it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // If user confirms, send a request to update the order status
                    window.location.href = 'update_order_status.php?order_id=<?php echo $order_id; ?>';
                } else {
                    // If user cancels, redirect back to orders.php
                    window.location.href = 'orders.php';
                }
            });
        </script>
    </body>

    </html>
    <?php
}
?>
