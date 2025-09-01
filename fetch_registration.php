<?php
session_start();

// Check if registration_id is provided in the POST data
if (!isset($_POST['registration_id'])) {
    echo "No registration ID provided.";
    exit;
}

$registration_id = $_POST['registration_id'];

// Connect to the database
include 'conn.php';

// Fetch details of the selected entry
$stmt = $conn->prepare("SELECT * FROM registration WHERE registration_id = ?");
$stmt->bind_param("i", $registration_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Output the details of the entry
    echo "<p><strong>Name:</strong> " . $row['name'] . "</p>";
    echo "<p><strong>Tanks:</strong> " . $row['tanks'] . "</p>";
    echo "<p><strong>Pictures:</strong> " . $row['pictures'] . "</p>";
    // You can output additional details here
} else {
    echo "Entry not found.";
}

$stmt->close();
$conn->close();
?>
