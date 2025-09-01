<?php
session_start();
include 'conn.php';
require 'config/db.php';

if (isset($_POST['submit'])) {
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (!$title) {
        $_SESSION['add-category'] = "Enter title";
    } elseif (!$description) {
        $_SESSION['add-category'] = "Enter description";
    }

    if (isset($_SESSION['add-category'])) {
        $_SESSION['add-category-data'] = $_POST; // Store form data to pre-fill the form
        header('location: ' . ROOT_URL . 'add_category.php');
        die();
    } else {
        // Prepare an SQL statement to prevent SQL injection
        $stmt = $connection->prepare("INSERT INTO categories (title, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $description);

        if ($stmt->execute()) {
            // Success message if needed
        } else {
            $_SESSION['add-category'] = "Couldn't add category";
            header('location: ' . ROOT_URL . 'add_category.php');
            die();
        }

        $stmt->close();
    }
}
?>
