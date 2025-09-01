<?php
include 'conn.php';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the showcase_id is set in the POST data
    if (isset($_POST['showcase_id'])) {
        // Sanitize the input to prevent SQL injection
        $showcase_id = mysqli_real_escape_string($conn, $_POST['showcase_id']);
        
        // Prepare a delete statement
        $deleteStmt = $conn->prepare("DELETE FROM showcase WHERE showcase_id = ?");
        $deleteStmt->bind_param("i", $showcase_id);

        // Execute the delete statement
        if ($deleteStmt->execute()) {
            // Delete successful, redirect back to the showcase page
            header("location: showcase.php");
            exit();
        } else {
            // Delete failed, handle error
            die("Error: Unable to delete event.");
        }
    } else {
        // If showcase_id is not set in POST data, redirect back to showcase page
        header("location: showcase.php");
        exit();
    }
} else {
    // If the form has not been submitted via POST, redirect back to showcase page
    header("location: showcase.php");
    exit();
}
?>
