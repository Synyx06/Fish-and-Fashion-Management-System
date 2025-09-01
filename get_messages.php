<?php
session_start();
include 'conn.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT m.*, u.name as sender_name, u.profile_picture as sender_image 
        FROM messages m 
        JOIN users u ON m.sender_id = u.user_id 
        WHERE m.receiver_id = ? AND m.is_read = 0 
        ORDER BY m.created_at DESC 
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = array();
while($row = $result->fetch_assoc()) {
    $messages[] = array(
        'id' => $row['message_id'],
        'message' => $row['message'],
        'sender_name' => $row['sender_name'],
        'sender_image' => $row['sender_image'],
        'created_at' => $row['created_at'],
        'is_read' => $row['is_read']
    );
}

header('Content-Type: application/json');
echo json_encode($messages);
?> 