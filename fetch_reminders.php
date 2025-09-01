<?php
// fetch_reminders.php
header('Content-Type: application/json');
include 'conn.php';

try {
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Query to get reminders with tank categories
    $query = "SELECT t.task_id, 
                     t.tank_id, 
                     t.task_name, 
                     t.due_date, 
                     COALESCE(t.completed, 0) as completed, 
                     c.tank_category 
              FROM tasks t
              LEFT JOIN cat c ON t.tank_id = c.tank_id
              ORDER BY t.due_date ASC";

    $result = $conn->query($query);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $reminders = array();
    
    while ($row = $result->fetch_assoc()) {
        $reminders[] = array(
            'task_id' => $row['task_id'],
            'tank_id' => $row['tank_id'],
            'tank_category' => $row['tank_category'] ?? 'Not Assigned',
            'task_name' => $row['task_name'],
            'due_date' => $row['due_date'],
            'completed' => $row['completed'] == 1 // Convert to boolean
        );
    }

    echo json_encode(['success' => true, 'data' => $reminders]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
