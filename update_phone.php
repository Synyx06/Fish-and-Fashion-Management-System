<?php
// Include your database connection file
include 'conn.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    exit('User not logged in');
}

// Retrieve user_id from session
$user_id = $_SESSION['user_id'];

// Get the new phone number from the POST request
$newPhone = $_POST['newPhone'];

// Update the phone number in the database
$update_phone_query = "UPDATE users SET phone_number = '$newPhone' WHERE user_id = $user_id";
if (mysqli_query($conn, $update_phone_query)) {
    // Phone number updated successfully
    // You can optionally send a success response back to the client
    echo 'Phone number updated successfully';
} else {
    // Error updating phone number
    // You can optionally send an error response back to the client
    echo 'Error updating phone number: ' . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>
