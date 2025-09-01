<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['award_name']) && isset($_POST['category'])) {
        $award_name = mysqli_real_escape_string($conn, $_POST['award_name']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        
        // Check if award already exists in this category
        $check_query = "SELECT award_id FROM category_awards 
                       WHERE award_name = '$award_name' 
                       AND category = '$category'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            echo "This award already exists in this category";
        } else {
            $query = "INSERT INTO category_awards (award_name, category) 
                     VALUES ('$award_name', '$category')";
            
            if (mysqli_query($conn, $query)) {
                echo "success";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    } else {
        echo "Missing required fields";
    }
} else {
    echo "Invalid request method";
}
?> 