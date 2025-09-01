<?php
include 'conn.php';
require 'config/db.php';

if (isset($_POST['submit'])) {
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $thumbnail = $_FILES['thumbnail'];

    $is_featured = $is_featured == 1 ? 1 : 0;

    // Validation
    if (!$title) {
        $_SESSION['add-post'] = "Enter post title";
    } elseif (!$category_id) {
        $_SESSION['add-post'] = "Select post category";
    } elseif (!$body) {
        $_SESSION['add-post'] = "Enter post body";
    } elseif (!$thumbnail['name']) {
        $_SESSION['add-post'] = "Choose post thumbnail";
    } else {
        // Handle file upload
        $thumbnail_name = basename($thumbnail['name']);
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $target_dir = 'image/';
        $target_file = $target_dir . $thumbnail_name;

        // Ensure the upload directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Move the uploaded file
        if (move_uploaded_file($thumbnail_tmp_name, $target_file)) {
            // Insert post into the database
            $query = "INSERT INTO post (title, body, category_id, is_featured, thumbnail) VALUES ('$title', '$body', '$category_id', '$is_featured', '$thumbnail_name')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['add-post-success'] = "Post added successfully!";
            } else {
                $_SESSION['add-post'] = "Database error: Could not add post";
            }
        } else {
            $_SESSION['add-post'] = "Failed to upload thumbnail";
        }
    }

    header("Location: add_post.php");
    exit();
}
?>
