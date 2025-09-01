<?php
include 'conn.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

// Get order details if order_id is provided
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    
    // Fetch order details
    $query = "SELECT orders.*, products.product_name, products.image, users.delivery_address, users.phone_number 
              FROM orders 
              JOIN products ON orders.product_id = products.product_id 
              JOIN users ON orders.user_id = users.user_id 
              WHERE orders.order_id = ? AND orders.user_id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $order = $row;
    } else {
        header("Location: orders.php");
        exit();
    }
} else {
    header("Location: orders.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $delivery_address = $_POST['delivery_address'];
    $phone_number = $_POST['phone_number'];
    $quantity = $_POST['quantity'];
    
    // Calculate new total price based on quantity
    $price_per_unit = $order['total_price'] / $order['quantity'];
    $new_total_price = $price_per_unit * $quantity;
    
    // Only allow editing if order is in Pending status
    if ($order['status'] == 'Pending') {
        $update_query = "UPDATE orders SET quantity = ?, total_price = ? WHERE order_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "idii", $quantity, $new_total_price, $order_id, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Update user details
            $update_user = "UPDATE users SET delivery_address = ?, phone_number = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($conn, $update_user);
            mysqli_stmt_bind_param($stmt, "ssi", $delivery_address, $phone_number, $user_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success_message = "Order updated successfully!";
                // Refresh order details
                $order['quantity'] = $quantity;
                $order['total_price'] = $new_total_price;
                $order['delivery_address'] = $delivery_address;
                $order['phone_number'] = $phone_number;
            } else {
                $error_message = "Error updating user details!";
            }
        } else {
            $error_message = "Error updating order!";
        }
    } else {
        $error_message = "Can only edit orders in 'Pending' status!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .product-image {
            max-width: 100px;
            height: auto;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'user_navbar.php'; ?>
            <div class="container">
                <h1 class="mb-4">Edit Order #<?php echo $order_id; ?></h1>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Product Details</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <img src="uploads/<?php echo $order['image']; ?>" alt="<?php echo $order['product_name']; ?>" class="product-image">
                            </div>
                            <div class="col-md-9">
                                <p><strong>Product Name:</strong> <?php echo $order['product_name']; ?></p>
                                <p><strong>Order Date:</strong> <?php echo $order['order_date']; ?></p>
                                <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
                                <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="post" action="">
                    <div class="mb-3">
                        <label for="delivery_address" class="form-label">Delivery Address</label>
                        <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" <?php echo ($order['status'] != 'Pending') ? 'disabled' : ''; ?>><?php echo htmlspecialchars($order['delivery_address']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($order['phone_number']); ?>" <?php echo ($order['status'] != 'Pending') ? 'disabled' : ''; ?>>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" value="<?php echo $order['quantity']; ?>" min="1" <?php echo ($order['status'] != 'Pending') ? 'disabled' : ''; ?>>
                    </div>
                    
                    <div class="mb-3">
                        <label for="total_price" class="form-label">Total Price</label>
                        <input type="text" class="form-control" id="total_price" value="<?php echo $order['total_price']; ?>" disabled>
                    </div>

                    <?php if ($order['status'] == 'Pending'): ?>
                        <button type="submit" class="btn btn-primary">Update Order</button>
                    <?php endif; ?>
                    <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
