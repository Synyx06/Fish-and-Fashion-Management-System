<?php
session_start();
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}


// Fetch data from guppy_tanks table
$query = "SELECT guppy_id, tank_size, tank_category, registration_id, tank_number, quantity FROM guppy_tanks";
$stmt = $conn->prepare($query);
$stmt->execute();
$results = $stmt->get_result();

if ($results) {
    echo "<table border='1'>
            <tr>
                <th>Guppy ID</th>
                <th>Tank Size</th>
                <th>Tank Category</th>
                <th>Registration ID</th>
                <th>Tank Number</th>
                <th>Quantity</th>
            </tr>";
    foreach ($results as $row) {
        echo "<tr>
                <td>{$row['guppy_id']}</td>
                <td>{$row['tank_size']}</td>
                <td>{$row['tank_category']}</td>
                <td>{$row['registration_id']}</td>
                <td>{$row['tank_number']}</td>
                <td>{$row['quantity']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No data found in guppy_tanks table.";
}
?>
