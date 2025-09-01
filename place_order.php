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

// Function to deduct product quantity
function deductProductQuantity($conn, $product_id, $quantityOrdered) {
    // Get current quantity of the product from products table
    $getQuantitySql = "SELECT quantity FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($getQuantitySql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $quantityResult = $stmt->get_result();
    
    if ($quantityResult && $quantityResult->num_rows > 0) {
        $currentQuantity = $quantityResult->fetch_assoc()['quantity'];

        // Subtract ordered quantity from current quantity
        $newQuantity = max(0, $currentQuantity - $quantityOrdered); // Ensure quantity doesn't go negative

        // Update product quantity in products table
        $updateProductSql = "UPDATE products SET quantity = ? WHERE product_id = ?";
        $updateStmt = $conn->prepare($updateProductSql);
        $updateStmt->bind_param("ii", $newQuantity, $product_id);
        return $updateStmt->execute(); // Return true if successful, false otherwise
    }
    return false; // Return false if product not found
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if product IDs and quantities are set
    if (isset($_POST['checked'], $_POST['quantity'])) {
        // Initialize an array to store any error messages
        $errors = [];

        // Check if payment method is selected
        if (isset($_POST['payment_method'])) {
            $payment_method = $_POST['payment_method'];
        } else {
            // Handle error if payment method is not selected
            $errors[] = "Payment method not selected.";
        }
        
        // Fetch delivery address for the user
        $fetch_address_query = "SELECT delivery_address FROM users WHERE user_id = $user_id";
        $address_result = mysqli_query($conn, $fetch_address_query);

        if ($address_result && mysqli_num_rows($address_result) > 0) {
            $address_row = mysqli_fetch_assoc($address_result);
            $delivery_address = $address_row['delivery_address'];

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
                    $product_name = $product['product_name']; // Retrieve product name

                    // Check if the product is in stock
                    if ($product['quantity'] <= 0) {
                        $errors[] = "Product $product_name is out of stock.";
                        continue; // Skip this product
                    }

                    // Calculate total price for this product
                    $total_price = $price * $quantity;

                    // Fetch user's name
                    $user_name_query = "SELECT name FROM users WHERE user_id = ?";
                    $stmt_user_name = mysqli_prepare($conn, $user_name_query);
                    mysqli_stmt_bind_param($stmt_user_name, "i", $user_id);
                    mysqli_stmt_execute($stmt_user_name);
                    $user_name_result = mysqli_stmt_get_result($stmt_user_name);
                    $user_name_row = mysqli_fetch_assoc($user_name_result);
                    $user_name = $user_name_row['name'] ?? 'Unknown User'; // Default to 'Unknown User' if not found

                    // Insert the order into the orders table along with delivery address
                    $insert_order_query = "INSERT INTO orders (user_id, product_id, product_name, quantity, price, total_price, delivery_address, payment_method) 
                    VALUES ($user_id, $product_id, '$product_name', $quantity, $price, $total_price, '$delivery_address', '$payment_method')";
                    $result = mysqli_query($conn, $insert_order_query);

                    if (!$result) {
                        // Failed to insert order, handle the error
                        $errors[] = "Failed to place order for product: $product_name";
                    } else {
                        // Get the last inserted order_id
                        $order_id = mysqli_insert_id($conn);

                        // Deduct the product quantity
                        if (!deductProductQuantity($conn, $product_id, $quantity)) {
                            $errors[] = "Failed to update quantity for product ID: $product_id";
                        }

                        // Create a descriptive notification message
                        $notification_message = "{$user_name} added an order for {$product['product_name']} with quantity {$quantity} via COD payment method";

                        // Insert notification into place_order_notif table
                        $insert_notification_query = "INSERT INTO place_order_notif (order_id, user_id, product_name, total_price, payment_method, order_date, notification_message, is_read, notification_type) 
                        VALUES (?, ?, ?, ?, ?, NOW(), ?, 0, 'order_notification')";
                        $stmt_notification = $conn->prepare($insert_notification_query);
                        
                        if ($stmt_notification) {
                            $stmt_notification->bind_param("iisdss", 
                                $order_id,           // order_id from the just-inserted order
                                $user_id,            // user_id from session
                                $product['product_name'], // product name
                                $total_price,        // total price of the order
                                $payment_method,     // payment method
                                $notification_message // descriptive notification message
                            );
                            if (!$stmt_notification->execute()) {
                                // Handle error if notification insertion fails
                                $errors[] = "Failed to insert notification: " . $stmt_notification->error;
                            }
                            $stmt_notification->close();
                        } else {
                            // Handle error if notification insertion fails
                            $errors[] = "Failed to prepare notification statement: " . $conn->error;
                        }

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
        } else {
            // Unable to fetch delivery address, handle the error
            $errors[] = "Failed to fetch delivery address for user.";
        }

        // If there are no errors, redirect to a thank you or order confirmation page
        if (empty($errors)) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>"; // Include SweetAlert 2 library
            echo "<script>
                    setTimeout(function() {
                        Swal.fire({
                            title: '<strong>Thank You for ordering!</u></strong>',
                            icon: 'success',
                            showCloseButton: true,
                            showCancelButton: false,
                            focusConfirm: false,
                            confirmButtonText: `
                                <i class='fa fa-thumbs-up'></i> Great!
                            `,
                            confirmButtonAriaLabel: 'Thumbs up, great!',
                            cancelButtonText: `
                                <i class='fa fa-thumbs-down'></i>
                            `,
                            cancelButtonAriaLabel: 'Thumbs down'
                        }).then(function() {
                            window.location.href = 'cart.php';
                        });
                    }, 500);
                  </script>";
        } else {
            // If there are errors, display them using SweetAlert
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>"; // Include SweetAlert 2 library
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Error!',
                            text: '" . implode('\\n', $errors) . "',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            window.location.href = 'cart.php'; // Redirect after closing the alert
                        });
                    });
                  </script>";
            exit(); // Stop further execution
        }
    } else {
        // Product IDs or quantities not set, handle the error
        echo "Product IDs or quantities not provided.";
    }
} else {
    // Invalid request method, handle the error
    echo "Invalid request method.";
}

// Close the database connection
mysqli_close($conn);
?>
