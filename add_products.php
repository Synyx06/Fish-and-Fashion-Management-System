<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: log_in.php'); // Redirect to login if not logged in
    exit;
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

    <title>Add Product</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        input[type="submit"],
        select {
            width: calc(100% - 10px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .error {
            background-color: #f44336;
            color: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>


    <div class="container">

        <a href="products.php" class="btn btn-primary">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <h1>Add Product</h1>
        <form method="post" action="" enctype="multipart/form-data">
            <label for="product_name">Product Name:</label><br>
            <input type="text" id="product_name" name="product_name" required><br>

            <label for="quantity">Quantity:</label><br>
            <input type="number" id="quantity" name="quantity" required><br>

            <label for="purchased_price">Purchased Price:</label><br>
            <input type="number" step="0.01" id="purchased_price" name="purchased_price" required><br>

            <label for="price">Price:</label><br>
            <input type="number" step="0.01" id="price" name="price" required><br><br>

            <label for="category">Category:</label><br>
            <select id="category" name="category" required>
                <option value="tank">Tank</option>
                <option value="substrate">Substrate</option>
                <option value="ornaments">Ornaments</option>
            </select><br><br>

            <label for="image">Product Image:</label><br>
            <input type="file" id="image" name="image" accept="image/*" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="5" cols="50" required></textarea><br><br>

            <input type="submit" name="submit" value="Add Product">
        </form>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function showAlert(title, text, icon) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    confirmButtonText: 'OK'
                });
            }
        </script>
        <?php


        if (isset($_POST['submit'])) {
            $product_name = $_POST['product_name'];
            $quantity = $_POST['quantity'];
            $purchased_price = $_POST['purchased_price'];
            $price = $_POST['price'];
            $category = $_POST['category'];
            $product_description = $_POST['description'];

            // File upload handling
            $image = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($image);

            move_uploaded_file($image_tmp, $target_file);

            // Check if the price is lower than the purchased price
            if ($price < $purchased_price) {
                echo "<script>Swal.fire('Error', 'Price cannot be lower than purchased price.', 'error');</script>";
            } else {
                // Check if the product name already exists
                $check_sql = "SELECT * FROM products WHERE product_name = '$product_name'";
                $check_result = $conn->query($check_sql);
                if ($check_result->num_rows > 0) {
                    echo "<script>Swal.fire('Error', 'Product name already exists.', 'error');</script>";
                } else {
                    // Insert the new product into the database
                    $sql = "INSERT INTO products (product_name, quantity, purchased_price, price, category, image, description)
                            VALUES ('$product_name', '$quantity', '$purchased_price', '$price', '$category', '$image', '$product_description')";

                    if ($conn->query($sql) === TRUE) {
                        echo "<script>Swal.fire('Success', 'New product added successfully', 'success');</script>";
                    } else {
                        echo "<script>Swal.fire('Error', '" . $sql . "<br>" . $conn->error . "', 'error');</script>";
                    }
                }
            }
        }
        ?>
    </div>
</body>

</html>