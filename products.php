<?php
// Check if orders have been processed in this session
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];
include 'conn.php';

// Fetch orders that have been processed
$sql = "SELECT order_id, product_id, quantity FROM orders WHERE processed = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orderId = $row['order_id'];
        $productId = $row['product_id'];
        $quantityOrdered = $row['quantity'];

        // Get current quantity of the product from products table
        $getQuantitySql = "SELECT quantity FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($getQuantitySql);
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $quantityResult = $stmt->get_result();

        if ($quantityResult->num_rows > 0) {
            $currentQuantity = $quantityResult->fetch_assoc()['quantity'];

            // Subtract ordered quantity from current quantity
            $newQuantity = max(0, $currentQuantity - $quantityOrdered); // Ensure quantity doesn't go negative

            // Update product quantity in products table
            $updateProductSql = "UPDATE products SET quantity = ? WHERE product_id = ?";
            $updateStmt = $conn->prepare($updateProductSql);
            $updateStmt->bind_param("ii", $newQuantity, $productId);
            $updateStmt->execute(); 
        }

        // Mark this order as processed
        $updateOrderSql = "UPDATE orders SET processed = 1 WHERE order_id = ?";
        $updateStmt = $conn->prepare($updateOrderSql);
        $updateStmt->bind_param("i", $orderId);
        $updateStmt->execute();
    }
}

if (isset($_GET['archive_id'])) {
    $archive_id = $_GET['archive_id'];

    // Prepare to fetch product details before archiving
    $fetchProductSql = "SELECT product_name FROM products WHERE product_id = ?";
    $fetchStmt = $conn->prepare($fetchProductSql);
    $fetchStmt->bind_param("i", $archive_id);
    $fetchStmt->execute();
    $fetchResult = $fetchStmt->get_result();

    if ($fetchResult->num_rows > 0) {
        $product = $fetchResult->fetch_assoc();
        $product_name = $product['product_name'];

        // Insert into archived_products table before archiving
        $insertArchivedSql = "INSERT INTO archived_products (product_id, product_name) VALUES (?, ?)";
        $insertArchivedStmt = $conn->prepare($insertArchivedSql);
        $insertArchivedStmt->bind_param("is", $archive_id, $product_name);

        if ($insertArchivedStmt->execute()) {
            // Prepare the archive statement
            $archiveSql = "DELETE FROM products WHERE product_id = ?";
            $archiveStmt = $conn->prepare($archiveSql);
            $archiveStmt->bind_param("i", $archive_id);

            if ($archiveStmt->execute()) {
                $success_message = "Product archived successfully.";
            } else {
                $error_message = "Error archiving product: " . $conn->error;
            }

            $archiveStmt->close();
        } else {
            // Log the error
            error_log("Error inserting into archived_products: " . $insertArchivedStmt->error);
            $error_message = "Error inserting into archived_products: " . $insertArchivedStmt->error;
        }

        $insertArchivedStmt->close();
    } else {
        $error_message = "Product not found.";
    }

    $fetchStmt->close();
}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Product Page</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        #div1 {
            margin-left: 1%;
        }


        h1 {
            margin-top: 20px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .no-products {
            text-align: center;
            margin-top: 20px;
            font-style: italic;
            color: #888;
        }

        .product-image {
            max-width: 100px;
            max-height: 100px;
        }

        .details-button,
        .restock-button {
            padding: 5px 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        
        .details-button:hover,
        .restock-button:hover {
            background-color: #45a049;
        }

        .details {
            display: none;
            margin-top: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .restock-form {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .restock-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .restock-form input[type="number"],
        .restock-form select,
        .restock-form textarea {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .restock-form input[type="submit"] {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .restock-form input[type="submit"]:hover {
            background-color: #45a049;
        }

        .in-stock {
            color: green;
            font-weight: bold;
        }
        .low-stock {
            color: orange;
            font-weight: bold;
        }
    </style>
    <script>
        function toggleDetails(id) {
            var details = document.getElementById('details-' + id);
            details.style.display = (details.style.display === 'none') ? 'block' : 'none';
        }

        function toggleRestockForm(id) {
            var form = document.getElementById('restock-form-' + id);
            form.style.display = (form.style.display === 'none') ? 'block' : 'none';
        }

        function restockFormChanged() {
            var type = document.getElementById('type').value;
            var quantityInput = document.getElementById('quantity');
            var restockButton = document.getElementById('restock-submit');

            if (type === 'returned') {
                quantityInput.disabled = true;
                quantityInput.value = 0;
                restockButton.value = 'Return';
            } else {
                quantityInput.disabled = false;
                restockButton.value = 'Restock';
            }
        }

        function openRestockModal(productId) {
            document.getElementById('modal_product_id').value = productId;
            $('#restockModal').modal('show'); // Use jQuery to show the modal
        }

        function deleteProduct(productId) {
            Swal.fire({
                title: "Are you sure?",
                text: "Please enter your password to confirm deletion:",
                icon: "warning",
                input: "password", // Use password input
                inputPlaceholder: "Enter your password",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                preConfirm: (inputValue) => {
                    if (!inputValue) {
                        Swal.showValidationMessage('You need to enter your password!');
                    } else {
                        // Here you can add your logic to verify the password
                        // For now, we will just proceed with deletion
                        window.location.href = 'products.php?archive_id=' + productId; // Redirect to delete action
                    }
                }
            });
        }
    </script>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <?php


if (isset($_POST['restock'])) {
    $product_id = $_POST['product_id'];
    $quantity_added = abs($_POST['quantity_added']); // Ensure quantity is positive
    $last_updated = date('Y-m-d H:i:s');

    // Update product quantity in products table
    $restock_sql = "UPDATE products SET quantity = quantity + ?, last_updated = ? WHERE product_id = ?";
    $stmt = $conn->prepare($restock_sql);
    $stmt->bind_param("isi", $quantity_added, $last_updated, $product_id);

    if ($stmt->execute()) {
        // Insert into restock_history
        $history_sql = "INSERT INTO restock_history (product_id, quantity_added, last_updated) VALUES (?, ?, ?)";
        $history_stmt = $conn->prepare($history_sql);
        $history_stmt->bind_param("iis", $product_id, $quantity_added, $last_updated);

        if ($history_stmt->execute()) {
            // Log the restock action
            $logSql = "INSERT INTO product_logs (product_id, action, quantity) VALUES (?, 'restock', ?)";
            $logStmt = $conn->prepare($logSql);
            $logStmt->bind_param("ii", $product_id, $quantity_added);
            $logStmt->execute();
            $logStmt->close();

            $success_message = "Product restocked successfully";
        } else {
            $error_message = "Error saving to restock history: " . $conn->error;
        }

        $history_stmt->close();
    } else {
        $error_message = "Error updating product: " . $conn->error;
    }

    $stmt->close();
}



$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
?>
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
            <?php include 'navbar.php'; ?>
                <!-- Topbar --> 
                <div>
                <div>
                    <h1 class="text-center mb-4">Products</h1>
                    <div id="div1">
                    <?php
                if (isset($success_message)) {
                    echo "<div style='color: #4CAF50; text-align: center; margin: 20px;'>$success_message</div>";
                } elseif (isset($error_message)) {
                    echo "<div class='error' style='color: #f44336; text-align: center; margin: 20px;'>$error_message</div>";
                }
                ?>  
                <div class="d-flex justify-content-front mt-3 mb-3" style="margin-right: 5%;">
                    <a class="btn btn-primary" href="add_products.php" role="button">Add Product</a>
                </div>
                        <table>
                            <tr>
                                <th>Product ID</th>
                                <th>Product Name</th>
                                <th>Stock</th>
                                <th>Stock Availability</th>
                                <th>Purchased Price</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                            <?php
                            while ($row = $result->fetch_assoc()) {
                                $stockAvailability = ($row["quantity"] > 10) ? "In Stock" : "Low Stock";
                                echo "<tr>
                <td>" . $row["product_id"] . "</td>
                <td>" . $row["product_name"] . "</td>
                <td>" . $row["quantity"] . "</td>
                <td class='" . ($row["quantity"] > 10 ? "in-stock" : "low-stock") . "'>" . $stockAvailability . "</td>
                <td>" . $row["purchased_price"] . "</td>
                <td>" . $row["price"] . "</td>
                <td>" . $row["category"] . "</td>
                <td><a href='view_details.php?product_id=" . $row["product_id"] . "'> 
                <img src='uploads/" . $row["image"] . "' class='product-image'></a></td>
                <td>
                    <a href='view_details.php?product_id=" . $row["product_id"] . "' class='btn btn-success mb-1' title='Details'>
                        <i class='bi bi-info-circle'></i>
                    </a>
                    <br>
                    <button class='btn btn-info mb-1' onclick='openRestockModal(" . $row["product_id"] . ")' title='Restock'>
                        <i class='bi bi-plus-circle'></i>
                    </button>
                    <br>
                   
                </td>
            </tr>
            <tr id='restock-form-" . $row["product_id"] . "' class='restock-form ml-5' style='display: none;'>
            <td colspan='7'>
            <form method='post' action=''>
            <input type='hidden' name='product_id' value='" . $row["product_id"] . "'>
            <label for='quantity_added'>Quantity Added:</label>
            <input type='number' id='quantity_added' name='quantity_added' required>
            
            <input type='submit' id='restock-submit' name='restock' value='Restock'>
        </form>

        </td>
    </tr>";
                            }
                            ?>
                        </table>
                        
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else {
        echo "<div class='no-products'>No products found</div>";
    }

    $conn->close();
    ?>

    <script>
        // Function to handle changes in the restock form
        function restockFormChanged() {
            var type = document.getElementById('type').value;
            var quantityInput = document.getElementById('quantity');
            var restockButton = document.getElementById('restock-submit');

            // If type is returned, disable quantity input and change button text
            if (type === 'Out') {
                quantityInput.disabled = true;
                quantityInput.value = 0;
                restockButton.value = 'Return';
            } else {
                quantityInput.disabled = false;
                restockButton.value = 'Restock';
            }
        }
    </script>

    <!-- Add this modal structure at the end of the body -->
    <div class="modal fade" id="restockModal" tabindex="-1" role="dialog" aria-labelledby="restockModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="restockModalLabel">Restock Product</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="restockForm" method="post" action="">
                        <input type="hidden" name="product_id" id="modal_product_id">
                        <div class="form-group">
                            <label for="quantity_added">Quantity Added:</label>
                            <input type="number" id="modal_quantity_added" name="quantity_added" required class="form-control">
                        </div>
                        <button type="submit" id="restock-submit" name="restock" class="btn btn-primary">Restock</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>