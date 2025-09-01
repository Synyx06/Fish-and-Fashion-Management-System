<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Fetch logs from the database
$sql = "SELECT pl.log_id, p.product_name, p.price, p.purchased_price, pl.action, pl.quantity, pl.timestamp 
        FROM product_logs pl 
        JOIN products p ON pl.product_id = p.product_id 
        ORDER BY pl.timestamp DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Logs</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #343a40;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-logs {
            text-align: center;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Product Update and Restock Logs</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Purchased Price</th>
                    <th>Action</th>
                    <th>Quantity</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['log_id']}</td>
                            <td>{$row['product_name']}</td>
                            <td>{$row['price']}</td>
                            <td>{$row['purchased_price']}</td>
                            <td>{$row['action']}</td>
                            <td>{$row['quantity']}</td>
                            <td>{$row['timestamp']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='no-logs'>No logs found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>