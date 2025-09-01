<?php
include 'conn.php'; // Include your database connection

// Prepare the SQL statement to fetch all product names
$sql = "SELECT product_name FROM products";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$productNames = [];
while ($row = $result->fetch_assoc()) {
    $productNames[] = $row; // Collect product names
}

$stmt->close();
$conn->close();

// Return the product names as a JSON response
header('Content-Type: application/json');
echo json_encode($productNames);
?>