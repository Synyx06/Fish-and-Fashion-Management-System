<?php
session_start();
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['registration_id'])) {
    $registration_id = $_POST['registration_id'];
    $tank_category = $_POST['tank_category'];
    $tank_id = $_POST['tank_id'];
    $showcase_id = isset($_POST['showcase_id']) ? $_POST['showcase_id'] : 1; // Get showcase_id from POST

    // Start transaction
    $conn->begin_transaction();

    try {
        // Fetch phone number and name from registration table
        $fetch_info = $conn->prepare("SELECT phone_number, name FROM registration WHERE registration_id = ?");
        $fetch_info->bind_param("i", $registration_id);
        $fetch_info->execute();
        $info_result = $fetch_info->get_result();
        $info_row = $info_result->fetch_assoc();
        $phone_number = $info_row['phone_number'];
        $name = $info_row['name']; // Fetch the name
        $fetch_info->close();

        // Fetch tank size from tanks table
        $fetch_size = $conn->prepare("SELECT tank_size FROM tanks WHERE tank_id = ?");
        $fetch_size->bind_param("s", $tank_id);
        $fetch_size->execute();
        $size_result = $fetch_size->get_result();
        $size_row = $size_result->fetch_assoc();
        $tank_size = $size_row['tank_size'];
        $fetch_size->close();

        // Insert into cat table
        $stmt = $conn->prepare("INSERT INTO cat (registration_id, name, tank_category, tank_id, tank_size, phone_number) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $registration_id, $name, $tank_category, $tank_id, $tank_size, $phone_number);
        $stmt->execute();
        $stmt->close();

        // Check if tank is occupied (has registration and category)
        $check_occupied = $conn->prepare("
            SELECT c.tank_id 
            FROM cat c 
            JOIN registration r ON c.registration_id = r.registration_id 
            WHERE c.tank_id = ? 
            AND c.registration_id IS NOT NULL 
            AND c.tank_category IS NOT NULL
        ");
        $check_occupied->bind_param("s", $tank_id);
        $check_occupied->execute();
        $is_occupied = $check_occupied->get_result()->num_rows > 0;
        $check_occupied->close();

        // Only generate tasks if tank is occupied
        if ($is_occupied) {
            // Fetch task templates and create tasks
            $templates_query = "SELECT * FROM task_templates WHERE tank_category = ?";
            $stmt_templates = $conn->prepare($templates_query);
            $stmt_templates->bind_param("s", $tank_category);
            $stmt_templates->execute();
            $result_templates = $stmt_templates->get_result();

            // Insert tasks for the occupied tank
            while ($template = $result_templates->fetch_assoc()) {
                $task_name = $template['task_name'];
                $interval_days = $template['interval_days'];
                
                // Calculate due date
                $due_date = date('Y-m-d', strtotime("+{$interval_days} days"));
                
                // Insert new task
                $stmt_task = $conn->prepare("INSERT INTO tasks (tank_id, task_name, due_date, completed) VALUES (?, ?, ?, 0)");
                $stmt_task->bind_param("sss", $tank_id, $task_name, $due_date);
                $stmt_task->execute();
                $stmt_task->close();
            }

            $stmt_templates->close();
            $message = 'Tank added successfully and tasks generated';
        } else {
            $message = 'Tank added successfully (no tasks generated for unoccupied tank)';
        }
        
        // Commit transaction if everything is successful
        $conn->commit();
        
        // Redirect with success message
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <title>Add Tanks</title>
        </head>
        <body>";
        echo "<script>
                Swal.fire({
                    title: 'Success!',
                    text: '$message',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'showcase.php'; // Redirect to showcase.php
                    }
                });
              </script>";
        echo "</body></html>";

    } catch (Exception $e) {
        // Rollback transaction if any error occurs
        $conn->rollback();
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <title>Add Tanks</title>
        </head>
        <body>";
        echo "<script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Error: " . addslashes($e->getMessage()) . "',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'showcase.php'; // Redirect to showcase.php
                    }
                });
              </script>";
        echo "</body></html>";
    }

    $conn->close();
    exit;
}
?>
