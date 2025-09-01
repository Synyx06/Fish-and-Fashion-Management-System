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

if (isset($_POST['checked']) && isset($_POST['quantity'])) {
    $selected_products = [];

    foreach ($_POST['checked'] as $product_id) {
        $product_id = intval($product_id);
        $quantity = intval($_POST['quantity'][$product_id]);

        if ($quantity <= 0) {
            continue;
        }

        $fetch_product_query = "SELECT * FROM products WHERE product_id = $product_id";
        $fetch_product_result = mysqli_query($conn, $fetch_product_query);

        if ($fetch_product_result && mysqli_num_rows($fetch_product_result) > 0) {
            $product = mysqli_fetch_assoc($fetch_product_result);
            $product['quantity'] = $quantity;
            $product['total_price'] = $product['price'] * $quantity; // Corrected calculation
            $selected_products[] = $product;
        }
    }
} else {
    echo "Product IDs or quantities not provided.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Order Summary</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- Custom styles for this template-->
<link href="css/sb-admin-2.min.css" rel="stylesheet">

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f9f9f9;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .grid-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-top: 20px;
    }

    .grid-item {
        background: white;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .section-title {
        font-size: 1.2em;
        font-weight: bold;
        padding: 10px;
        margin-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .order-items {
        margin-bottom: 20px;
    }

    .order-item {
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 15px;
        padding: 15px;
        border-bottom: 1px solid #eee;
        align-items: center;
    }

    .order-item img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
    }

    .item-details {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .item-details h4 {
        margin: 0;
        color: #333;
    }

    .price-info {
        margin: 15px 0;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 4px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        margin: 5px 0;
        padding: 5px 0;
    }

    .total-row {
        border-top: 2px solid #dee2e6;
        margin-top: 10px;
        padding-top: 10px;
        font-weight: bold;
        font-size: 1.1em;
    }

    .payment-section {
        margin: 15px 0;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 4px;
    }

    .payment-section .form-check {
        margin: 10px 0;
    }

    .payment-section .form-check-label {
        font-weight: 500;
        color: #333;
        margin-left: 8px;
    }

    .delivery-info {
        margin: 15px 0;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 4px;
    }

    .delivery-info .price-row {
        margin: 8px 0;
    }

    .delivery-info .price-row span:first-child {
        color: #666;
        font-weight: 500;
    }

    .delivery-info .price-row span:last-child {
        text-align: right;
        color: #333;
    }

    .btn-place-order {
        width: 100%;
        padding: 12px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 1.1em;
        cursor: pointer;
        margin-top: 20px;
        transition: background-color 0.2s;
    }

    .btn-place-order:hover {
        background-color: #218838;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        margin-bottom: 20px;
        color: #fff;
        background-color: #007bff;
        border-radius: 4px;
        text-decoration: none;
    }

    .back-button:hover {
        background-color: #0056b3;
        color: #fff;
    }
</style>

</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
        <?php include 'user_navbar.php'; ?>

            <div class="container">
                <a href="cart.php" class="back-button">
                    <i class="fa-solid fa-arrow-left"></i> Back to Cart
                </a>

                <form action="place_order.php" method="POST">
                    <div class="grid-container">
                        <!-- Left Column - Order Items -->
                        <div class="grid-item">
                            <div class="section-title">Order Summary</div>
                            <div class="order-items">
                                <?php
                                $grand_total = 0;
                                foreach ($selected_products as $product) {
                                    $grand_total += $product['total_price'];
                                ?>
                                    <div class="order-item">
                                        <img src='uploads/<?php echo htmlspecialchars($product['image']); ?>' alt='<?php echo htmlspecialchars($product['product_name']); ?>'>
                                        <div class="item-details">
                                            <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                                            <div>Quantity: <?php echo $product['quantity']; ?></div>
                                            <div>Price: ₱<?php echo number_format($product['price'], 2); ?></div>
                                            <div>Total: ₱<?php echo number_format($product['total_price'], 2); ?></div>
                                        </div>
                                        <input type="hidden" name="checked[]" value="<?php echo $product['product_id']; ?>">
                                        <input type="hidden" name="quantity[<?php echo $product['product_id']; ?>]" value="<?php echo $product['quantity']; ?>">
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <!-- Right Column - Payment Details -->
                        <div class="grid-item">
                            <div class="section-title">Payment Details</div>
                            <div class="price-info">
                                <div class="price-row">
                                    <span>Subtotal:</span>
                                    <span>₱<?php echo number_format($grand_total, 2); ?></span>
                                </div>
                                <div class="price-row">
                                    <span>Delivery Fee:</span>
                                    <span>₱200.00</span>
                                </div>
                                <div class="price-row total-row">
                                    <span>Total Amount:</span>
                                    <span>₱<?php echo number_format($grand_total + 200, 2); ?></span>
                                </div>
                            </div>

                            <div class="section-title">Delivery Information</div>
                            <div class="delivery-info">
                                <div class="price-row">
                                    <span>Estimated Delivery Time:</span>
                                    <span>3 days</span>
                                </div>
                                <div class="price-row">
                                    <span>Delivery Address:</span>
                                    <span>
                                        <?php 
                                        $fetch_user_query = "SELECT barangay, block_and_lot, zip_code, subdivision FROM users WHERE user_id = $user_id";
                                        $fetch_user_result = mysqli_query($conn, $fetch_user_query);
                                        $user_data = mysqli_fetch_assoc($fetch_user_result);
                                        
                                        echo htmlspecialchars($user_data['block_and_lot']) . ", ";
                                        echo htmlspecialchars($user_data['barangay']) . ", ";
                                        echo htmlspecialchars($user_data['subdivision']) . "<br>";
                                        echo "ZIP Code: " . htmlspecialchars($user_data['zip_code']);
                                        ?>
                                    </span>
                                </div>
                            </div>

                            <div class="section-title">Payment Method</div>
                            <div class="payment-section">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_method" value="COD" checked>
                                    <label class="form-check-label" for="payment_method">
                                        Cash on Delivery
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn-place-order">Place Order</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</body>

</html>

<?php
mysqli_close($conn);
?>