<?php
include 'conn.php'; // Include your database connection file
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user_id from session
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if product IDs and quantities are set
    if (isset($_POST['showcase_id'], $_FILES['payment_proof'])) {
        $showcase_id = $_POST['showcase_id'];

        // Check if the file is uploaded without errors
        if ($_FILES['payment_proof']['error'] == UPLOAD_ERR_OK) {
            // Get the name of the uploaded file
            $payment_filename = $_FILES['payment_proof']['name'];

            // Prepare and execute the query to update the payment filename in the database
            $stmt = $conn->prepare("UPDATE registration SET payment = ? WHERE showcase_id = ?");
            $stmt->bind_param("si", $payment_filename, $showcase_id);
            $stmt->execute();

            if (!$stmt->error) {
                // Redirect to user_registrations.php after successful upload
                header("Location: user_registrations.php");
                exit();
            } else {
                // Redirect to user_registrations.php with error message
                header("Location: user_registrations.php?error=upload_failed");
                exit();
            }

            // Close statement
            $stmt->close();
        } else {
            // Redirect to user_registrations.php with error message
            header("Location: user_registrations.php?error=upload_error");
            exit();
        }
    } else {
        // Redirect to user_registrations.php with error message
        header("Location: user_registrations.php?error=incomplete_data");
        exit();
    }
} else {
    // Redirect to user_registrations.php with error message
    header("Location: user_registrations.php?error=invalid_request");
    exit();
}

// Close the database connection
mysqli_close($conn);
?>
