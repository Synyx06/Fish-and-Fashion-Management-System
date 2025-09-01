<?php
include 'conn.php'; // Include your database connection file

if (isset($_GET['tank_id'])) {
    $tank_id = $_GET['tank_id'];

    // Example: Assuming you're only fetching details for tank 1
    if ($tank_id == 1) {
        // Fetch registration_id, tank_category, and name for tank 1
        $stmt = $conn->prepare("SELECT registration_id, tank_category, name FROM cat WHERE tank_category = 'Tank 1' LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo json_encode($row);
        } else {
            echo json_encode(["error" => "No details found for Tank 1."]);
        }
    } else {
        echo json_encode(["error" => "Details not available for this tank."]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Tank ID not provided."]);
}

$conn->close();
?>
