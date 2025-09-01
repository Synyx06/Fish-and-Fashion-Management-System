<?php
include 'conn.php';

if (isset($_GET['event_id'])) {
    $event_id = mysqli_real_escape_string($conn, $_GET['event_id']);
    
    $query = "SELECT w.winner_name, w.category, ca.award_name 
              FROM winners w 
              JOIN category_awards ca ON w.award_id = ca.award_id 
              WHERE w.showcase_id = ?";
              
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $event_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $winners = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $winners[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($winners);
    exit;
}

echo json_encode([]);
?> 