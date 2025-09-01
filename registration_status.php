<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["registration_id"])) {
    $registration_id = $_POST["registration_id"];
    $new_status = $_POST["status"];

    // Update the registration status
    $sql = "UPDATE registration SET status=? WHERE registration_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_status, $registration_id);

    if ($stmt->execute()) {
        // Registration status updated successfully
        echo json_encode(array("status" => "success", "message" => "Registration status updated successfully."));
    } else {
        // Error updating registration status
        echo json_encode(array("status" => "error", "message" => "Error updating registration status: " . $stmt->error));
    }

    $stmt->close();
}

$conn->close();
exit();
?>
