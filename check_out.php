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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if product IDs and quantities are set
    if (isset($_POST['checked']) && isset($_POST['quantity'])) {
        // Initialize an array to store any error messages
        $errors = [];

        // Loop through each selected product
        foreach ($_POST['checked'] as $product_id) {
            // Validate and sanitize the product ID and quantity
            $product_id = intval($product_id);
            $quantity = intval($_POST['quantity'][$product_id]);

            // Validate quantity
            if ($quantity <= 0) {
                // Invalid quantity, skip this product
                $errors[] = "Invalid quantity for product ID: $product_id";
                continue;
            }

            // Fetch product details from the database
            $fetch_product_query = "SELECT * FROM products WHERE product_id = $product_id";
            $fetch_product_result = mysqli_query($conn, $fetch_product_query);

            if ($fetch_product_result && mysqli_num_rows($fetch_product_result) > 0) {
                $product = mysqli_fetch_assoc($fetch_product_result);
                $price = $product['price'];
                $product_name = $product['product_name'];

                // Calculate total price for this product
                $total_price = $price * $quantity;

                // Insert the order into the orders table
                $insert_order_query = "INSERT INTO orders (user_id, product_id, quantity, price, total_price) VALUES ($user_id, $product_id, $quantity, $price, $total_price)";
                $result = mysqli_query($conn, $insert_order_query);

                if (!$result) {
                    // Failed to insert order, handle the error
                    $errors[] = "Failed to place order for product: $product_name";
                } else {
                    // Remove the checked out item from the cart
                    $remove_cart_item_query = "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id";
                    $remove_cart_item_result = mysqli_query($conn, $remove_cart_item_query);

                    if (!$remove_cart_item_result) {
                        // Failed to remove item from cart, handle the error
                        $errors[] = "Failed to remove product ID $product_id from cart.";
                    }
                }
            } else {
                // Product not found in the database, handle the error
                $errors[] = "Product with ID $product_id not found.";
            }
        }

        // If there are no errors, redirect to the order summary page
        if (empty($errors)) {
            header("Location: order_summary.php");
            exit();
        }

        // If there are errors, display them
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<p>$error</p>";
            }
        }
    } else {
        // Product IDs or quantities not set, handle the error
        echo "Product IDs or quantities not provided.";
    }
} else {
    // Invalid request method, handle the error
    echo "Invalid request method.";
}
?>
