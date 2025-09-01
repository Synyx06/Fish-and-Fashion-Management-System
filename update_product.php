<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $purchased_price = $_POST['purchased_price'];
    $description = $_POST['description'];
    $password = $_POST['password']; // Validate password as needed

    // Initialize a variable to hold the image path
    $imagePath = null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageName = basename($_FILES['image']['name']); // Get only the image name
        $imagePath = 'uploads/' . $imageName; // Full path for saving the file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            // Image uploaded successfully
        } else {
            echo "Error uploading the image.";
            exit();
        }
    } else {
        // Handle the case where no new image is uploaded
        $imageName = null; // or keep the existing image name if needed
    }

    // Prepare the SQL statement
    if ($imageName) {
        // If a new image was uploaded, include it in the update
        $sql = "UPDATE products SET product_name=?, price=?, purchased_price=?, description=?, image=? WHERE product_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $product_name, $price, $purchased_price, $description, $imageName, $product_id);
    } else {
        // If no new image was uploaded, update without changing the image
        $sql = "UPDATE products SET product_name=?, price=?, purchased_price=?, description=? WHERE product_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $product_name, $price, $purchased_price, $description, $product_id);
    }

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        // Success message or redirect
        header("Location: products.php?success=Product updated successfully");
        exit();
    } else {
        // Error handling
        echo "Error updating product: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>