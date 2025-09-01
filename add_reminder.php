<?php
session_start();
include 'conn.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $category = trim($_POST['category']);
    $time = $_POST['time'];
    $message = trim($_POST['message']);
    
    // Prepare an SQL statement to insert the new reminder
    $stmt = $conn->prepare("INSERT INTO reminders (category, time, message, completed) VALUES (?, ?, ?, ?)");
    $completed = 0; // New reminders are not completed by default
    $stmt->bind_param("sssi", $category, $time, $message, $completed);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect back to the main page after successful insertion
        header("Location: reminders.php");
        exit();
    } else {
        // Handle errors during insertion
        echo "Error: " . $stmt->error;
    }

    // Close the statement and the connection
    $stmt->close();
    $conn->close();
} else {
    // If the form is not submitted, redirect to the main page
    header("Location: reminders.php");
    exit();
}
?>
