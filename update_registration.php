<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["registration_id"]) && isset($_POST["status"])) {
    $registration_id = $_POST["registration_id"];
    $new_status = $_POST["status"];
    $denial_reason = isset($_POST["denial_reason"]) ? $_POST["denial_reason"] : null;

    // Update the registration status
    $sql = "UPDATE registration SET status=?, denial_reason=? WHERE registration_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $new_status, $denial_reason, $registration_id);

    if ($stmt->execute()) {
        // Registration status updated successfully
        echo json_encode(array("status" => "success", "message" => "Registration status updated successfully."));
    } else {
        // Error updating registration status
        echo json_encode(array("status" => "error", "message" => "Error updating registration status: " . $stmt->error));
    }

    $stmt->close();
} else {
    echo json_encode(array("status" => "error", "message" => "Invalid request."));
}

$conn->close();
exit();
?>
