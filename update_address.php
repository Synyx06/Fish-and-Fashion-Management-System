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

// Get the new address and phone number from the POST request
$newBarangay = $_POST['barangay'];
$newBlockAndLot = $_POST['block_and_lot'];
$newZipCode = $_POST['zip_code'];
$newSubdivision = $_POST['subdivision'];
$newPhoneNumber = $_POST['phone_number'];

// Update the address and phone number in the database
$update_address_query = "UPDATE users SET barangay = '$newBarangay', block_and_lot = '$newBlockAndLot', zip_code = '$newZipCode', subdivision = '$newSubdivision', phone_number = '$newPhoneNumber' WHERE user_id = $user_id";

if (mysqli_query($conn, $update_address_query)) {
    // Address updated successfully
    echo 'Address updated successfully';
} else {
    // Error updating address
    echo 'Error updating address: ' . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>
