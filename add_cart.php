<?php
include 'conn.php'; // Include your database connection file
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Initialize variables for alert type and message
$alertType = '';
$message = '';

// Initialize a variable to track success or error messages
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_user_id = $_SESSION['user_id']; // Retrieve user_id from session
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);

    // Ensure that the user_id from the session matches the user_id in the POST data
    if ($session_user_id != $user_id) {
        $alertType = 'error';
        $message = 'Unauthorized access';
    } else {
        $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
        $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

        // Fetch product name and price from the database based on product_id
        $fetch_product_query = "SELECT product_name, price FROM products WHERE product_id = $product_id";
        $fetch_product_result = mysqli_query($conn, $fetch_product_query);

        if ($fetch_product_result && mysqli_num_rows($fetch_product_result) > 0) {
            $product_row = mysqli_fetch_assoc($fetch_product_result);
            $product_name = $product_row['product_name'];
            $price = $product_row['price'];
            $total_price = $price * $quantity;

            // Insert the product into the cart as a new order
            $insert_cart_query = "INSERT INTO cart (product_id, quantity, user_id, product_name, price, total_price) VALUES ($product_id, $quantity, $user_id, '$product_name', $price, $total_price)";
            $result = mysqli_query($conn, $insert_cart_query);

            if ($result) {
                $alertType = 'success';
                $message = 'Product added to cart successfully!';
            } else {
                $alertType = 'error';
                $message = 'Failed to add product to cart.';
            }
        } else {
            $alertType = 'error';
            $message = 'Product not found.';
        }
    }
} else {
    echo "<p>Invalid request</p>";
    exit();
}

// At the end of the file, output the alert message if it exists
if ($alertType) {
?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Add to Cart</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    </head>

    <body>
        <script>
            Swal.fire({
                title: "<?php echo $alertType === 'success' ? 'Success!' : 'Error!'; ?>",
                text: "<?php echo $message; ?>",
                icon: "<?php echo $alertType; ?>", // Use 'success', 'error', 'warning', or 'info'
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'user_products.php'; // Redirect to orders page
                }
            });
        </script>
    </body>

    </html>
<?php
}
?>
