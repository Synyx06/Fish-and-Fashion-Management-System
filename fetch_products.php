<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.product {
    position: relative;
    background: #fff;
    margin: 15px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
}

.product:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.product-image {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin-bottom: 10px;
}

.product-name {
    font-size: 1.2em;
    margin: 10px 0;
    color: #333;
}

.product-description {
    color: #555;
    margin-bottom: 15px;
}

.add-to-cart-button {
    border: none;
    background: transparent;
    cursor: pointer;
    padding: 10px;
    border-radius: 5px;
    transition: background 0.3s ease;
    display: block;
    margin: 10px auto;
}

.add-to-cart-button i {
    color: black;
    font-size: 1.5em;
    margin-top: 5px;
}

.add-to-cart-button:hover {
    background: rgba(0, 0, 0, 0.1);
}
    </style>
</head>
<body>
<?php
include 'conn.php';
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];



$minPrice = isset($_POST['minPrice']) ? (int)$_POST['minPrice'] : 0;
$maxPrice = isset($_POST['maxPrice']) ? (int)$_POST['maxPrice'] : PHP_INT_MAX;
$category = isset($_POST['category']) ? $_POST['category'] : 'all';
$search = isset($_POST['search']) ? $_POST['search'] : '';

$sql = "SELECT * FROM products WHERE price >= ? AND price <= ?";
if ($category !== 'all') {
    $sql .= " AND category = ?";
}
if (!empty($search)) {
    $sql .= " AND product_name LIKE ?";
}

$stmt = $conn->prepare($sql);
if ($category !== 'all' && !empty($search)) {
    $searchTerm = '%' . $search . '%';
    $stmt->bind_param('iiss', $minPrice, $maxPrice, $category, $searchTerm);
} elseif ($category !== 'all') {
    $stmt->bind_param('iis', $minPrice, $maxPrice, $category);
} elseif (!empty($search)) {
    $searchTerm = '%' . $search . '%';
    $stmt->bind_param('iis', $minPrice, $maxPrice, $searchTerm);
} else {
    $stmt->bind_param('ii', $minPrice, $maxPrice);
}
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);

foreach ($products as $product) {
    echo '<a href="view_products.php?id=' . $product['product_id'] . '" class="product-link">';
    echo '<div class="product">';
    echo '<h3 class="product-name">' . htmlspecialchars($product['product_name']) . '</h3>';
    echo '<p>Category: ' . htmlspecialchars($product['category']) . '</p>';
    echo '<p>Price: ₱' . htmlspecialchars($product['price']) . '</p>';
    if (!empty($product['image'])) {
        echo '<img src="uploads/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['product_name']) . '" class="product-image">';
    }
    echo '<div class="action-icons">';
    echo '<form action="add_cart.php" method="POST" style="display:inline;">';
    echo '<input type="hidden" name="product_id" value="' . $product['product_id'] . '">';
    echo '<input type="hidden" name="user_id" value="' . $_SESSION['user_id'] . '">';
    echo '<input type="hidden" name="quantity" value="1">';
    echo '<button type="submit" title="Add to Cart" class="add-to-cart-button">';
    echo '<i class="bi bi-cart-plus"></i>';
    echo '</button>';
    echo '</form>';
    echo '</div>';
    echo '</div>';
    echo '</a>';
}
?>
</body>
</html>
