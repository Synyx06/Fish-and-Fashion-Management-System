<?php
session_start();
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Initialize variables for date range
$start_date = "";
$end_date = "";
$result = null;

// Check if the form is submitted for filtering by date range
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['start_date']) && !empty($_POST['end_date'])) {
        $start_date = $_POST['start_date'];
        $end_date = date('Y-m-d', strtotime($_POST['end_date'])); // Add one day to the end date

        // Query to fetch inventory data only within the specific date range
        $sql = "SELECT p.product_id, p.product_name, p.quantity, p.category,
                       r.last_updated, r.quantity_added, COALESCE(SUM(s.total_quantity), 0) AS total_sold
                FROM products p
                LEFT JOIN restock_history r ON p.product_id = r.product_id
                LEFT JOIN sales s ON p.product_id = s.product_id
                WHERE r.last_updated BETWEEN ? AND ?
                GROUP BY p.product_id, r.last_updated, r.quantity_added
                ORDER BY p.product_name";

        // Prepare and bind the query
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        echo "<p class='no-data'>Please select both start and end dates.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Inventory Report</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .inventory-report {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .inventory-report table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .inventory-report table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f8f9fc;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        h2 {
            text-align: center;
        }

        .no-data {
            text-align: center;
            margin-top: 20px;
            font-style: italic;
            color: #888;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.html'; ?>

    <div id="content-wrapper" class="d-sm-flex flex-column" style="background-color: #eefafd;">
        <div id="content">
            <?php include 'navbar.php'; ?>

            <div class="inventory-report col-md-11">
                <h2>Generate Inventory Report</h2>

                <!-- Date Range Filter Form -->
                <form method="POST" action="">
                    <label for="start_date">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>">

                    <label for="end_date">End Date:</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>">

                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
                <br>

                <?php
                if ($result && $result->num_rows > 0) {
                    echo "
                    <table>
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>In-Stock</th>
                                <th>Stocks Sold</th>
                                <th>Latest Restock Date</th>
                                <th>Restocked Quantity</th>
                            </tr>
                        </thead>
                        <tbody>";

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>" . htmlspecialchars($row["product_name"]) . "</td>
                            <td>" . htmlspecialchars($row["category"]) . "</td>
                            <td>" . htmlspecialchars($row["quantity"]) . "</td>
                            <td>" . htmlspecialchars($row["total_sold"]) . "</td>
                            <td>" . ($row["last_updated"] ? htmlspecialchars($row["last_updated"]) : 'No Restock History') . "</td>
                            <td>" . ($row["quantity_added"] ? htmlspecialchars($row["quantity_added"]) : 'N/A') . "</td>
                        </tr>";
                    }

                    echo "</tbody></table>";
                } else {
                    echo "<p class='no-data'>No products found for the selected date range.</p>";
                }

                $conn->close();
                ?>

            </div>
        </div>
    </div>

</body>

</html>
