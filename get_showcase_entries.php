<?php
include 'conn.php';
header('Content-Type: application/json');

$showcase_id = $_GET['showcase_id'];

$query = "SELECT c.category, c.name, a.award_name 
          FROM cat c 
          LEFT JOIN awards a ON c.tank_id = a.tank_id AND a.showcase_id = c.showcase_id
          WHERE c.showcase_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $showcase_id);
$stmt->execute();
$result = $stmt->get_result();

$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}

echo json_encode($entries);
?>
