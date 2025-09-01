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
        $end_date = date('Y-m-d', strtotime($_POST['end_date']));

        // Query to fetch sales report data within the specified date range
        $sql = "SELECT o.order_id, 
                       u.name AS customer_name, 
                       p.product_name, 
                       p.purchased_price, 
                       p.price AS selling_price, 
                       o.order_date, 
                       SUM(o.quantity) AS total_quantity, 
                       SUM(p.price * o.quantity) AS total_price
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                JOIN products p ON o.product_id = p.product_id
                WHERE o.status = 'Delivered' AND o.order_date BETWEEN ? AND ?
                GROUP BY o.order_id, u.name, p.product_name, p.purchased_price, p.price, o.order_date";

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

    <title>Sales Report</title>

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

        .sales-report {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .sales-report table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .sales-report table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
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

                /* Print styles */
                @media print {
            body * {
                visibility: hidden; /* Hide everything */
            }

            .sales-report, .sales-report * {
                visibility: visible; /* Show only the sales report */
            }

            .sales-report {
                position: absolute; /* Position the report for printing */
                left: 0;
                top: 0;
            }

            @page {
                margin: 20mm; /* Set page margins */
            }

            .button-group {
                display: none; /* Hide the button group when printing */
            }
        }
    </style>
</head>

<body>

    <?php include 'sidebar.html'; ?>

    <div id="content-wrapper" class="d-sm-flex flex-column" style="background-color: #eefafd;">
        <div id="content">
            <?php include 'navbar.php'; ?>

            <div class="sales-report col-md-11">
                <h2>Generate Sales Report</h2>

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
                                <th>Order ID</th>
                                <th>Order Date</th>
                                <th>Customer Name</th>
                                <th>Product Name</th>
                                <th>Total Quantity Sold</th>
                                <th>Purchased Price</th>
                                <th>Selling Price</th>
                                <th>Total Price</th>
                                <th>Profit</th>
                            </tr>
                        </thead>
                        <tbody>";

                    $totalProfit = 0;

                    while ($row = $result->fetch_assoc()) {
                        $totalQuantity = $row['total_quantity'];
                        $purchasedPrice = $row['purchased_price'];
                        $sellingPrice = $row['selling_price'];
                        $totalPrice = $row['total_price'];

                        // Calculate profit
                        $profit = $totalPrice - ($purchasedPrice * $totalQuantity);
                        $totalProfit += $profit;

                        echo "<tr>
                            <td>" . htmlspecialchars($row["order_id"]) . "</td>
                            <td>" . htmlspecialchars($row["order_date"]) . "</td>
                            <td>" . htmlspecialchars($row["customer_name"]) . "</td>
                            <td>" . htmlspecialchars($row["product_name"]) . "</td>
                            <td>" . htmlspecialchars($totalQuantity) . "</td>
                            <td>" . htmlspecialchars($purchasedPrice) . "</td>
                            <td>" . htmlspecialchars($sellingPrice) . "</td>
                            <td>" . htmlspecialchars($totalPrice) . "</td>
                            <td>" . htmlspecialchars($profit) . "</td>
                        </tr>";
                    }

                    // Display total profit in the footer row
                    echo "<tr><td></td><td colspan='7'></td><td style='font-size:25px; color:black;'><strong>Total Profit: " . htmlspecialchars($totalProfit) . "</strong></td></tr>";
                    echo "</tbody></table>";
                } else {
                    echo "<p class='no-data'>No sales data found for the selected date range.</p>";
                }

                $conn->close();
                ?>
                <div class="button-group">
                    <button class="btn btn-success mt-3" onclick="downloadPDF()">Download PDF</button>
                    <button class="btn btn-info mt-3" onclick="window.print()">Print Report</button>
                </div>
            </div>
        </div>
    </div>
    <script>
    function downloadPDF() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        window.location.href = `generate_sales_pdf.php?start_date=${startDate}&end_date=${endDate}`;
    }
</script>
</body>

</html>