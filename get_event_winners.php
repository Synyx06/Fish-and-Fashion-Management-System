<?php
include 'conn.php';

if (isset($_GET['event_id'])) {
    $event_id = mysqli_real_escape_string($conn, $_GET['event_id']);
    
    // Query to get winners with participant details
    $query = "SELECT w.*, p.name as participant_name, p.school 
              FROM winners w 
              JOIN registration p ON w.registration_id = p.registration_id 
              WHERE w.showcase_id = ? 
              ORDER BY w.place ASC";
              
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $event_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $winners = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $winners[] = array(
            'place' => $row['place'],
            'participant_name' => $row['winner_name'],
            'school' => $row['school'],
            'award' => $row['award']
        );
    }
    
    header('Content-Type: application/json');
    echo json_encode($winners);
    exit;
}

echo json_encode([]);
