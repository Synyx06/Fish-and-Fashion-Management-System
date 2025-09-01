<?php
include 'conn.php';

// Get today's date
$today = date('Y-m-d');

// Fetch task templates
$templates = $conn->query("SELECT * FROM task_templates");

while ($template = $templates->fetch_assoc()) {
    $task_name = $template['task_name'];
    $interval_days = $template['interval_days'];
    $tank_category = $template['tank_category'];

    // Fetch tanks that are occupied and match the category from the 'cat' table
    $tanks = $conn->query("
        SELECT * FROM tanks 
        WHERE tank_category = '$tank_category' 
        AND tank_number IN (SELECT tank_id FROM cat)
    ");

    while ($tank = $tanks->fetch_assoc()) {
        $tank_id = $tank['tank_number'];

        // Check if there's an incomplete task with today's due date
        $task_exists = $conn->query("
            SELECT 1 FROM tasks
            WHERE tank_id = '$tank_id' AND task_name = '$task_name'
            AND completed = FALSE AND DATE(due_date) = '$today'
        ");

        if ($task_exists->num_rows == 0) {
            // Insert the task if it doesn't already exist
            $due_date = date('Y-m-d', strtotime("+$interval_days days"));
            $conn->query("
                INSERT INTO tasks (tank_id, task_name, due_date, created_by)
                VALUES ('$tank_id', '$task_name', '$due_date', 'system')
            ");
        }
    }
}

echo "System-generated tasks updated.";
$conn->close();
?>
