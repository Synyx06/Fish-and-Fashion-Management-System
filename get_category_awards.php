<?php
include 'conn.php';

header('Content-Type: application/json');

if(isset($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    
    $query = "SELECT award_id as id, award_name as name 
              FROM award_types 
              WHERE category = '$category'";
    
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        echo json_encode(['error' => mysqli_error($conn)]);
        exit;
    }
    
    $awards = [];
    while($row = mysqli_fetch_assoc($result)) {
        $awards[] = $row;
    }
    
    echo json_encode($awards);
} else {
    echo json_encode(['error' => 'No category provided']);
}
?> 