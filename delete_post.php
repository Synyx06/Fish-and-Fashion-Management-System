<?php
session_start();
include 'conn.php';

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Check if the ID is provided
if (isset($_GET['id'])) {
    $post_id = $_GET['id'];

    // Prepare the SQL statement to delete the post
    $stmt = $conn->prepare("DELETE FROM post WHERE id = ?");
    $stmt->bind_param("i", $post_id);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to the posts page with a success message
        $_SESSION['message'] = "Post deleted successfully.";
        header("Location: admin_index.php");
    } else {
        // Redirect to the posts page with an error message
        $_SESSION['error'] = "Error: Could not delete post.";
        header("Location: admin_index.php");
    }

    // Close the statement
    $stmt->close();
} else {
    // Redirect to the posts page with an error message if no ID is provided
    $_SESSION['error'] = "Error: Invalid post ID.";
    header("Location: admin_index.php");
}

// Close the database connection
$conn->close();
?>
