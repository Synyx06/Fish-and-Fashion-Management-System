<?php
include 'conn.php'; // Include your database connection file
session_start();

// Check if user is logged in as a user or admin
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user_id or admin_id from session
$user_id = $_SESSION['user_id'] ?? null;
$admin_id = $_SESSION['admin_id'] ?? null;

// Get the order ID from the query parameter
$order_id = $_GET['order_id'] ?? null;

if ($order_id) {
    // Fetch order details along with user name, phone number, product name, quantity, and product image
    $fetch_order_query = "
        SELECT orders.*, users.name, users.phone_number, products.image AS product_image, products.product_name 
        FROM orders 
        JOIN users ON orders.user_id = users.user_id 
        JOIN products ON orders.product_id = products.product_id 
        WHERE orders.order_id = ?";
    
    $stmt_order = $conn->prepare($fetch_order_query);
    $stmt_order->bind_param("i", $order_id);
    $stmt_order->execute();
    $order_result = $stmt_order->get_result();

    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_all(MYSQLI_ASSOC); // Fetch all items for the order
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Receipt</title>
            <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700" rel="stylesheet">
            <style>
                body {
                    font-family: 'Nunito', sans-serif;
                    margin: 0;
                    
                    background-color: #f9f9f9;
                }
                .receipt-container {
                    max-width: 600px;
                    margin: auto;
                    padding: 20px;
                    background: white;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                }
                .header {
                    text-align: center;
                    margin-bottom: 20px;
                }
                .header img {
                    max-width: 100px;
                }
                .header h1 {
                    margin: 10px 0;
                    font-size: 24px;
                }
                .header p {
                    margin: 5px 0;
                    font-size: 14px;
                }
                .receipt-details {
                    margin: 20px 0;
                }
                .receipt-details p {
                    margin: 5px 0;
                }
                .footer {
                    margin-top: 30px;
                    text-align: center;
                    font-size: 12px;
                    color: #777;
                }
                .total {
                    font-weight: bold;
                    font-size: 18px;
                }
                .product-image {
                    width: 100px; /* Adjust size as needed */
                    height: auto;
                    margin-top: 10px;
                }
            </style>
        </head>
        <body>
            <div class="receipt-container">
                <div class="header">
                    <img src="logos.png" alt="Fins and Fashion Logo"> <!-- Placeholder for logo -->
                    <h1>Fins and Fashion</h1>
                    <p>Your trusted partner in fashion</p>
                </div>
                <div class="receipt-details">
                    <h2>Receipt</h2>
                    <p>Receipt ID: FNF<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></p>
                    <p>Name: <?php echo htmlspecialchars($order[0]['name']); ?></p>
                    <p>Phone Number: <?php echo htmlspecialchars($order[0]['phone_number']); ?></p>
                    <h3>Items:</h3>
                    <?php foreach ($order as $item) { ?>
                        <p>Product Name: <?php echo htmlspecialchars($item['product_name']); ?></p>
                        <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                        <img src="uploads/<?php echo htmlspecialchars($item['product_image']); ?>" alt="Product Image" class="product-image"> <!-- Display product image -->
                    <?php } ?>
                    <p>Delivery Address: <?php echo htmlspecialchars($order[0]['delivery_address']); ?></p>
                    <p class="total">Total Price: ₱<?php echo htmlspecialchars(array_sum(array_column($order, 'total_price'))); ?></p>
                </div>
                <div class="footer">
                    <p>Thank you for your purchase!</p>
                    <p>Visit us at www.finsandfashion.com</p>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Order not found.";
    }
} else {
    echo "No order ID provided.";
}

// Close the database connection
mysqli_close($conn);
?>