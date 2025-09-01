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

// Fetch cart items for the logged-in user, grouped by product and summing the quantities
$fetch_cart_query = "SELECT products.product_name, products.image, SUM(cart.quantity) as total_quantity, products.price, products.product_id
                    FROM cart
                    INNER JOIN products ON cart.product_id = products.product_id
                    WHERE cart.user_id = $user_id
                    GROUP BY products.product_name, products.image, products.price, products.product_id";
$fetch_cart_result = mysqli_query($conn, $fetch_cart_query);

// Fetch delivery details from the users table
$fetch_user_query = "SELECT barangay, block_and_lot, zip_code, subdivision, phone_number FROM users WHERE user_id = $user_id";
$fetch_user_result = mysqli_query($conn, $fetch_user_query);
$user_data = mysqli_fetch_assoc($fetch_user_result);

$barangay = $user_data['barangay'];
$block_and_lot = $user_data['block_and_lot'];
$zip_code = $user_data['zip_code'];
$subdivision = $user_data['subdivision'];
$phone_number = $user_data['phone_number'];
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
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">

    <title>Cart</title>

    <!-- Bootstrap CSS from CDN -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/sb-admin-2.min.css">

    <style>
                body {
            font-family: Arial, sans-serif;
                        margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 20 auto;
            padding: 20px;
        }

table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
        }

        th,
        td {
           
            padding: 8px;
            text-align: left;
            position: relative;
            /* To position the X icon */
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        .product-image {
            width: 100px;
            height: auto;
        }

        .total-price {
            font-weight: bold;
            margin-top: 10px;
        }

        .checkout-btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
                        cursor: pointer;
        margin-top: 10px;
            float: right;
        }

        .remove-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: transparent;
            border: none;
            color: red;
            font-size: 18px;
            cursor: pointer;
                    }

        .add {
            background-color: #bcbcbc;
            padding: 10px;
            border-radius: 10px;
            color: black;
        }
.card {
    position: relative; /* Ensure it has a positioning context */
    z-index: 1; /* Lower than the notification */
        }
    </style>
</head>
<!-- Custom styles for this template-->
<link href="css/sb-admin-2.min.css" rel="stylesheet">

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'user_navbar.php'; ?>
            <div class="container ">
                <h1>Shopping Cart</h1>

                
                <!-- Display delivery details in a card -->
                <div class="row">
                    <div class="col-md-7">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="mb-0">Delivery Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row mb-1">
                                    <div class="col-4"><strong>Barangay:</strong></div>
                            <div class="col-8"><?php echo htmlspecialchars($barangay); ?></div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-4"><strong>Block and Lot:</strong></div>
                            <div class="col-8"><?php echo htmlspecialchars($block_and_lot); ?></div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-4"><strong>Zip Code:</strong></div>
                            <div class="col-8"><?php echo htmlspecialchars($zip_code); ?></div>
                        </div>
                        <div class="row mb-1">
                                    <div class="col-4"><strong>Subdivision:</strong></div>
                            <div class="col-8"><?php echo htmlspecialchars($subdivision); ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-4"><strong>Phone Number:</strong></div>
                            <div class="col-8"><?php echo htmlspecialchars($phone_number); ?></div>
                                </div>
                                <button type="button" class="btn btn-primary" id="editAddressBtn" data-bs-toggle="modal" data-bs-target="#editAddressModal">Edit</button>
                            </div>
                        </div>
                    </div>
                                    </div>

    <!-- Modal for editing address -->
    <div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAddressModalLabel">Edit Address</h5>
                    <button type="button" class="btn btn-secondary" id="closeModalBtn">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editAddressForm">
                        <div class="mb-3">
                            <label for="newBarangay" class="form-label">Barangay</label>
                            <input type="text" class="form-control" id="newBarangay" name="barangay" value="<?php echo htmlspecialchars($barangay); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="newBlockAndLot" class="form-label">Block and Lot</label>
                            <input type="text" class="form-control" id="newBlockAndLot" name="block_and_lot" value="<?php echo htmlspecialchars($block_and_lot); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="newZipCode" class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="newZipCode" name="zip_code" value="<?php echo htmlspecialchars($zip_code); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="newSubdivision" class="form-label">Subdivision</label>
                            <input type="text" class="form-control" id="newSubdivision" name="subdivision" value="<?php echo htmlspecialchars($subdivision); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="newPhoneNumber" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="newPhoneNumber" name="phone_number" value="<?php echo htmlspecialchars($phone_number); ?>" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    
                    <button type="button" class="btn btn-primary" id="saveAddressBtn">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editAddressModal = new bootstrap.Modal(document.getElementById('editAddressModal'));

            document.getElementById('editAddressBtn').addEventListener('click', function() {
                editAddressModal.show();
            });

            // Redirect to cart.php when the close button is clicked
            document.getElementById('closeModalBtn').addEventListener('click', function() {
                window.location.href = 'cart.php';
            });

            document.getElementById('saveAddressBtn').addEventListener('click', function() {
                var form = document.getElementById('editAddressForm');      
                var formData = new FormData(form);
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'update_address.php', true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            // Redirect to cart.php after saving changes
                            window.location.href = 'cart.php';
                        } else {
                            console.error('Error updating address: ' + xhr.responseText);
                        }
                    }
                };
                xhr.send(formData);
            });
});
                </script>

                <form action="order_summary.php" method="POST">
                    <table>
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Price</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($cart_item = $fetch_cart_result->fetch_assoc()) {
                                $totalPrice = $cart_item['price'] * $cart_item['total_quantity'];
                                echo "<tr>";
                                echo "<td><input type='checkbox' name='checked[]' value='" . htmlspecialchars($cart_item['product_id']) . "'></td>";
                                echo "<td><img src='uploads/" . htmlspecialchars($cart_item['image']) . "' alt='" . htmlspecialchars($cart_item['product_name']) . "' class='product-image'></td>";
                                echo "<td>" . htmlspecialchars($cart_item['product_name']) . "</td>";
                                echo "<td><input type='number' name='quantity[" . htmlspecialchars($cart_item['product_id']) . "]' value='" . htmlspecialchars($cart_item['total_quantity']) . "' min='1'></td>";
                                echo "<td>" . number_format($cart_item['price'], 2) . "</td>";
                                echo "<td>" . number_format($totalPrice, 2) . "</td>";
                                echo "<td>
                                       <button type='button' class='remove-btn' data-product-id='" . htmlspecialchars($cart_item['product_id']) . "'><i class='bi bi-x-square-fill'></i></button>
                                   </td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <input type="submit" class="checkout-btn mb-5" value="Check Out">
                </form>
            </div>
        </div>
    </div>

    
    <!-- Script to handle removing items from the cart -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listener to all remove buttons
            var removeButtons = document.querySelectorAll('.remove-btn');
            removeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    var productId = this.getAttribute('data-product-id');
                    removeItemFromCart(productId);
                });
            });

            // Function to remove item from the cart
            function removeItemFromCart(productId) {
                // Send AJAX request to remove item from cart
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'remove_from_cart.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            // Item removed successfully, you can update the UI if needed
                            // For example, remove the corresponding row from the table
                            // Or reload the page to reflect the changes
                            location.reload(); // Reload the page for demonstration
                        } else {
                            // Handle error
                            console.error('Error removing item from cart: ' + xhr.responseText);
                        }
                    }
                };
                xhr.send('product_id=' + productId);
            }
        });
    </script>

</body>

</html>

<?php
// Close the database connection
mysqli_close($conn);
?>