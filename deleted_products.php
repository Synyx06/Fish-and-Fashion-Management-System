<?php
include 'conn.php'; // Include your database connection file
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: log_in.php'); // Redirect to login if not logged in
    exit;
}

// Fetch deleted products
$sql = "SELECT * FROM archived_products ORDER BY deleted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deleted Products</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
</head>
<body>
    <div class="container">
        <h1>Deleted Products</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Deleted At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['product_id']}</td>
                            <td>{$row['product_name']}</td>
                            <td>{$row['deleted_at']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No deleted products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>