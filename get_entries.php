<?php
include 'conn.php';
header('Content-Type: application/json');

$category = $_GET['category'];
$showcase_id = $_GET['showcase_id'];

$query = "SELECT tank_id, name FROM cat WHERE category = ? AND showcase_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("si", $category, $showcase_id);
$stmt->execute();
$result = $stmt->get_result();

$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}

echo json_encode($entries);
?>
