<?php
include 'conn.php';

$category = $_POST['category'];
$stmt = $conn->prepare("SELECT tank_number FROM tanks WHERE tank_category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();

$tanks = [];
while ($row = $result->fetch_assoc()) {
    $tanks[] = $row;
}

echo json_encode(['status' => 'success', 'tanks' => $tanks]);
$stmt->close();
$conn->close();
