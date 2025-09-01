<?php
include 'conn.php';
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];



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
    <title>Product Details</title>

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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            display: flex;
            flex-direction: row;
        }

        .left-column,
        .right-column {
            flex: 1;
            margin: 20px;
        }

        .product-image {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 5px;
        }

        .product-details {
            margin-top: 20px;
        }

        h1 {
            color: #333;
        }

        .price {
            font-size: 24px;
            color: #333;
            margin: 10px 0;
        }

        .stock {
            font-size: 18px;
            color: green;
            margin-bottom: 20px;
        }

        .description {
            margin: 20px 0;
            color: #666;
        }

        .add-to-cart {
            display: flex;
            align-items: center;
        }

        .quantity {
            width: 50px;
            margin-right: 10px;
        }

        .btn-add-to-cart {
            padding: 10px 20px;
            border: none;
            background-color: #28a745;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-add-to-cart:hover {
            background-color: #218838;
        }

        .thumbnails {
            display: flex;
            margin-top: 20px;
        }

        .thumbnail img {
            width: 80px;
            height: 80px;
            margin-right: 10px;
            cursor: pointer;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>

<body>
<?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

 <!-- Topbar -->
 <?php include 'user_navbar.php'; ?>
            <div class="container">

                <?php
                // Include your database connection file

                // Check if the product ID is provided in the URL
                if (isset($_GET['id'])) {
                    // Sanitize the input to prevent SQL injection
                    $product_id = mysqli_real_escape_string($conn, $_GET['id']);

                    // Query to fetch the product details based on the provided ID
                    $product_query = "SELECT * FROM products WHERE product_id = $product_id";

                    // Execute the query
                    $product_result = mysqli_query($conn, $product_query);

                    // Check if a product is found
                    if (mysqli_num_rows($product_result) > 0) {
                        // Fetch the product details as an associative array
                        $product = mysqli_fetch_assoc($product_result);

                        // Display the product details
                        echo "<div>";
                        echo "<a href='user_products.php' class='btn btn-primary'>";
                        echo "<i class='fa-solid fa-arrow-left'></i>";
                        echo "</a>";
                        echo "</div>";
                        echo "<div class='left-column'>";
                        if (!empty($product['image'])) {
                            echo "<img src='uploads/" . htmlspecialchars($product['image']) . "' alt='" . htmlspecialchars($product['product_name']) . "' class='product-image'>";
                        }
                        echo "<div class='thumbnails'>";
                        if (!empty($product['image'])) {
                            echo "<div class='thumbnail'><img src='uploads/" . htmlspecialchars($product['image']) . "' alt='Thumbnail'></div>";
                        }
                        // Add more thumbnails as needed
                        echo "</div>";
                        echo "</div>";
                        echo "<div class='right-column'>";
                        echo "<h1>" . htmlspecialchars($product['product_name']) . "</h1>";
                        echo "<p class='price'>₱" . htmlspecialchars($product['price']) . "</p>";
                        echo "<p class='stock'>Available stock: " . htmlspecialchars($product['quantity']) . "</p>";
                        
                        // Check if stock is 0
                        if ($product['quantity'] > 0) {
                            echo "<div class='add-to-cart'>";
                            echo "<form id='add-to-cart-form' action='add_cart.php' method='POST'>";
                            echo "<input type='hidden' name='user_id' value='" . htmlspecialchars($user_id) . "'>";
                            echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($product_id) . "'>";
                            echo "<input type='number' name='quantity' class='quantity' min='1' value='1'>";
                            echo "<button type='submit' class='btn-add-to-cart'>Add to cart</button>";
                            echo "</form>";
                            echo "</div>";
                        } else {
                            echo "<p class='out-of-stock'>This product is currently out of stock.</p>";
                        }

                        echo "<div class='description'>";
                        echo "<p>" . htmlspecialchars($product['description']) . "</p>";
                        echo "</div>";
                        echo "</div>";
                    } else {
                        // If no product found with the provided ID
                        echo "Product not found";
                    }
                } else {
                    // If no product ID provided in the URL
                    echo "Product ID not provided";
                }
                ?>

                <script>
                    $(document).ready(function() {
                        $('#add-to-cart-form').submit(function(event) {
                            // Check if the stock is 0 before submitting
                            var stockQuantity = parseInt($('.stock').text().match(/\d+/)[0]); // Extract the stock number from the text
                            if (stockQuantity === 0) {
                                event.preventDefault(); // Prevent default form submission
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Out of Stock',
                                    text: 'This product is currently out of stock and cannot be added to the cart.'
                                });
                                return;
                            }

                            event.preventDefault(); // Prevent default form submission

                            // Serialize form data
                            var formData = $(this).serialize();

                            // AJAX request to handle form submission
                            $.ajax({
                                type: 'POST',
                                url: 'add_cart.php', // Replace with the path to your PHP script
                                data: formData,
                                success: function(response) {
                                    // Display SweetAlert for success message
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: 'Product added to cart successfully!',
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                },
                                error: function() {
                                    // Display SweetAlert for error message
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Failed to add product to cart.'
                                    });
                                }
                            });
                        });
                    });
                </script>

            </div>
        </div>
    </div>
</body>

</html>