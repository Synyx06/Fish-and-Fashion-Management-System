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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
           
        }

        .product-details {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        .product-details p {
            margin: 10px 0;
        }

        .product-details p strong {
            margin-right: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="product-details">
                <a href="products.php" class="btn btn-primary">
                    <i class="fa-solid fa-arrow-left"></i></a>
                <?php
                

                if (isset($_GET['product_id'])) {
                    $product_id = $_GET['product_id'];

                    // Query to get product details, including the image
                    $product_sql = "SELECT * FROM products WHERE product_id = $product_id";
                    $product_result = $conn->query($product_sql);

                    if ($product_result->num_rows > 0) {
                        $product_row = $product_result->fetch_assoc();

                        echo "<h2>Product Details</h2>
              <div style='display: flex; justify-content: space-between;'>
                  <div style='flex: 1; padding: 20px;'>
                      <form action='update_product.php' method='POST' enctype='multipart/form-data'>
                          <input type='hidden' name='product_id' value='" . htmlspecialchars($product_row["product_id"]) . "'>
                          <div class='form-group'>
                              <label for='product_name'><strong>Product Name:</strong></label>
                              <input type='text' class='form-control col-md-5' id='product_name' name='product_name' value='" . htmlspecialchars($product_row["product_name"]) . "' required>
                          </div>
                          <div class='form-group'>
                              <label for='price'><strong>Price:</strong></label>
                              <input type='number' class='form-control col-md-5'' id='price' name='price' value='" . htmlspecialchars($product_row["price"]) . "' step='0.01' required>
                          </div>
                          <div class='form-group'>
                              <label for='purchased_price'><strong>Purchased Price:</strong></label>
                              <input type='number' class='form-control col-md-5'' id='purchased_price' name='purchased_price' value='" . htmlspecialchars($product_row["purchased_price"]) . "' step='0.01' required>
                          </div>
                          <div class='form-group'>
                              <label for='description'><strong>Description:</strong></label>
                              <textarea id='description' name='description' class='form-control' rows='5' required>" . htmlspecialchars($product_row["description"]) . "</textarea>
                          </div>
                          <div class='form-group'>
                              <label for='image'><strong>Change Image:</strong></label>
                              <input type='file' class='form-control-file' id='image' name='image' accept='image/*'>
                          </div>
                          <div class='form-group'>
                              <label for='password'><strong>Password:</strong></label>
                              <input type='password' class='form-control col-md-5'' id='password' name='password' required>
                          </div>
                          <p><input type='submit' value='Update Product' class='btn btn-primary'></p>
                      </form>
                  </div>
              </div>";

                // Display the product image with adjusted size
                $imagePath = 'uploads/' . htmlspecialchars($product_row["image"]); // Adjust the path as necessary
                if (file_exists($imagePath)) {
                    echo "<img src='$imagePath' alt='Product Image' style='max-width:300px; max-height:300px; width:auto; height:auto;'>";
                } else {
                    echo "<p>Image not found.</p>";
                }

                echo "
                      </form>
                  </div>
              </div>";
                    } else {
                        echo "Product not found";
                    }
                } else {
                    echo "Product ID not provided"; 
                }

                $conn->close();
                ?>

            </div>
        </div>
    </div>

    <script>
        document.querySelector('form').onsubmit = function() {
            var price = parseFloat(document.getElementById('price').value);
            var purchasedPrice = parseFloat(document.getElementById('purchased_price').value);
            if (price < purchasedPrice) {
                swal("Error!", "Price cannot be less than Purchased Price.", "error");
                return false; // Prevent form submission
            }
            return true; // Allow form submission
        };
    </script>
</body>

</html>