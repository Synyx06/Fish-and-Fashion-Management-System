<?php
header('Content-Type: application/json');
include 'conn.php';

try {
    if (!isset($_GET['tank_id'])) {
        throw new Exception('Tank ID not provided');
    }

    $tank_id = $_GET['tank_id'];
    
    // Modified query to match your database structure
    $query = "SELECT r.*, c.tank_id, c.tank_category, c.tank_size 
              FROM registrations r 
              INNER JOIN cat c ON r.id = c.registration_id 
              WHERE c.tank_id = ?";
    
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("s", $tank_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Debug: Print the data being returned
        error_log(print_r($row, true));
        
        echo json_encode([
            'success' => true,
            'data' => [
                'registration_id' => $row['id'], // Adjust field name if different
                'name' => $row['name'] ?? 'N/A',
                'phone_number' => $row['phone'] ?? 'N/A', // Adjust field name if different
                'email' => $row['email'] ?? 'N/A',
                'tank_id' => $row['tank_id'],
                'tank_category' => $row['tank_category'],
                'tank_size' => $row['tank_size'],
                'registration_date' => $row['created_at'] ?? 'N/A' // Adjust field name if different
            ]
        ]);
    } else {
        throw new Exception('No registration found for tank ID: ' . $tank_id);
    }

} catch (Exception $e) {
    error_log("Error in get_registration_details.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$stmt->close();
$conn->close();
?> 