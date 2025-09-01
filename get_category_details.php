<?php
header('Content-Type: application/json');
include 'conn.php';

try {
    if (!isset($_GET['tank_id'])) {
        throw new Exception('Tank ID not provided');
    }

    $tank_id = $_GET['tank_id'];
    
    // Updated query to get phone_number from cat table
    $query = "SELECT c.tank_id, 
                     c.tank_category, 
                     c.tank_size,
                     c.phone_number,
                     c.registration_id,
                     r.name
              FROM cat c
              LEFT JOIN registration r ON c.registration_id = r.registration_id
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
        echo json_encode([
            'success' => true,
            'data' => [
                'tank_id' => $row['tank_id'],
                'tank_category' => $row['tank_category'],
                'tank_size' => $row['tank_size'],
                'name' => $row['name'],
                'phone_number' => $row['phone_number']  
            ]
        ]);
    } else {
        throw new Exception('No details found for tank ID: ' . $tank_id);
    }

} catch (Exception $e) {
    error_log("Error in get_category_details.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?> 