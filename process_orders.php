<?php
include 'conn.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Fetch orders with status "Accepted", "Shipped", or "Delivered"
$sql = "SELECT product_id, quantity FROM orders WHERE status IN ('Accepted', 'Shipped', 'Delivered')";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productId = $row['product_id'];
        $quantityOrdered = $row['quantity'];

        // Get current quantity of the product from products table
        $getQuantitySql = "SELECT quantity FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($getQuantitySql);
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $quantityResult = $stmt->get_result();
        
        if ($quantityResult && $quantityResult->num_rows > 0) {
            $currentQuantity = $quantityResult->fetch_assoc()['quantity'];

            // Subtract ordered quantity from current quantity
            $newQuantity = max(0, $currentQuantity - $quantityOrdered); // Ensure quantity doesn't go negative

            // Update product quantity in products table
            $updateProductSql = "UPDATE products SET quantity = ? WHERE product_id = ?";
            $updateStmt = $conn->prepare($updateProductSql);
            $updateStmt->bind_param("ii", $newQuantity, $productId);
            $updateStmt->execute();
        }
    }
}

// Close the connection
$conn->close();
?> 