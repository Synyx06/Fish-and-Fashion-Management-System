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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the product_id to remove
    if (isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];

        // Delete the item from the cart
        $remove_query = "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id";
        mysqli_query($conn, $remove_query);
    }
}

// Redirect back to the cart page
header("Location: cart.php");
exit();

// Close the database connection
mysqli_close($conn);
?>
