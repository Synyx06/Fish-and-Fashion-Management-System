<?php
// Check if orders have been processed in this session
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];
include 'conn.php';

// Retrieve selected product name from the dropdown
$selectedProduct = isset($_POST['product_name']) ? $_POST['product_name'] : '';

// Retrieve selected number of entries per page from the dropdown
$entriesPerPage = isset($_POST['entries_per_page']) ? (int)$_POST['entries_per_page'] : 10; // Default to 10

// Fetch sales report data including customer name, product name, purchased price, selling price, and order date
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
        WHERE o.status = 'Delivered'";

// Add filter for selected product name
if (!empty($selectedProduct) && $selectedProduct !== 'All Products') {
    $sql .= " AND p.product_name = ?";
}

// Modify the SQL query to include LIMIT
$sql .= " GROUP BY o.order_id, u.name, p.product_name, p.purchased_price, p.price, o.order_date LIMIT ?";

// Prepare the statement
$stmt = $conn->prepare($sql);

// Bind parameters if a specific product is selected
if (!empty($selectedProduct) && $selectedProduct !== 'All Products') {
    $stmt->bind_param("si", $selectedProduct, $entriesPerPage);
} else {
    $stmt->bind_param("i", $entriesPerPage);
}

$stmt->execute();
$result = $stmt->get_result();

$totalProfit = 0; // Initialize total profit variable

// Include FPDF library
require_once('fpdf/fpdf.php'); // Ensure you have FPDF installed and the path is correct


?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Sales Report</title>

    <!-- Bootstrap CSS -->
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
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            padding: 0px;
        }

        .sales-report {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            padding: 20px;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #e0e0e0;
        }

        th {
            background-color: #f8f9fc;
            font-weight: 600;
            color: #4a5568;
        }

        .price-column {
            text-align: right;
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
        }

        .price-positive {
            color: #28a745;
        }

        .price-negative {
            color: #dc3545;
        }

        .total-row {
            background-color: #f8f9fc;
            font-weight: bold;
        }

        .currency-symbol {
            font-size: 0.9em;
            margin-right: 2px;
        }

        /* Specific column widths */
        th:nth-child(1), td:nth-child(1) { width: 15%; } /* Order ID */
        th:nth-child(2), td:nth-child(2) { width: 15%; } /* Order Date */
        th:nth-child(3), td:nth-child(3) { width: 20%; } /* Customer Name */
        th:nth-child(4), td:nth-child(4) { width: 20%; } /* Product Name */
        th:nth-child(5), td:nth-child(5) { width: 10%; } /* Total Quantity Sold */
        th:nth-child(6), td:nth-child(6) { width: 10%; } /* Purchased Price */
        th:nth-child(7), td:nth-child(7) { width: 10%; } /* Selling Price */
        th:nth-child(8), td:nth-child(8) { width: 10%; } /* Total Price */
        th:nth-child(9), td:nth-child(9) { width: 10%; } /* Profit */

        /* Add background color to even table rows */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .no-sales {
            text-align: center;
            margin-top: 20px;
            font-style: italic;
            color: #888;
        }

        /* Footer row styling */
        .footer-row {
            font-size: 18px;
            font-weight: bold;
            color: black;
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

        .logo {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
        }

        .logo img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            display: inline-block;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column"    style="background-color: #eefafd;">
        <!-- Main Content -->
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="sales-report col-md-11">

                <h2>Sales Report</h2>

                <form method="post" action="sales.php" class="mb-4 col-md-4">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="productSelect">Product Name</label>
                            <select id="productSelect" name="product_name" class="form-control" onchange="this.form.submit()">
                                <option value="">Select a product</option>
                                <option value="All Products" <?php echo ($selectedProduct === 'All Products') ? 'selected' : ''; ?>>All</option>
                                <option value="Small Guppy Tank" <?php echo ($selectedProduct === 'Small Guppy Tank') ? 'selected' : ''; ?>>Small Tank</option>
                                <option value="Guppy Tank Big" <?php echo ($selectedProduct === 'Guppy Tank Big') ? 'selected' : ''; ?>>Big Tank</option>
                                <option value="Flourite Dark 5g" <?php echo ($selectedProduct === 'Flourite Dark 5g') ? 'selected' : ''; ?>>Flourite 5g</option>
                                <option value="Tweeky Wood" <?php echo ($selectedProduct === 'Tweeky Wood') ? 'selected' : ''; ?>>Tweeky Wood</option>
                                <option value="Moss tree" <?php echo ($selectedProduct === 'Moss tree') ? 'selected' : ''; ?>>Moss Tree</option>
                                <!-- Add more products as needed -->
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="entriesPerPage">Entries Per Page</label>
                            <select id="entriesPerPage" name="entries_per_page" class="form-control" onchange="this.form.submit()">
                                <option value="5" <?php echo ($entriesPerPage === 5) ? 'selected' : ''; ?>>5</option>
                                <option value="10" <?php echo ($entriesPerPage === 10) ? 'selected' : ''; ?>>10</option>
                                <option value="20" <?php echo ($entriesPerPage === 20) ? 'selected' : ''; ?>>20</option>
                                <option value="50" <?php echo ($entriesPerPage === 50) ? 'selected' : ''; ?>>50</option>
                            </select>
                        </div>
                    </div>
                </form>
                <?php
                if ($result->num_rows > 0) {
                    echo "<table class='table table-hover'>";
                    echo "<thead><tr>
                            <th>Order ID</th>
                            <th>Order Date</th>
                            <th>Customer Name</th>
                            <th>Product Name</th>
                            <th>Total Quantity Sold</th>
                            <th class='price-column'>Purchased Price</th>
                            <th class='price-column'>Selling Price</th>
                            <th class='price-column'>Total Price</th>
                            <th class='price-column'>Profit</th>
                          </tr></thead><tbody>";

                    while ($row = $result->fetch_assoc()) {
                        $profit = ($row['selling_price'] - $row['purchased_price']) * $row['total_quantity'];
                        $totalProfit += $profit;

                        echo "<tr>";
                        echo "<td>" . $row['order_id'] . "</td>";
                        echo "<td>" . date('M d, Y', strtotime($row['order_date'])) . "</td>";
                        echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                        echo "<td>" . $row['total_quantity'] . "</td>";
                        echo "<td class='price-column'><span class='currency-symbol'>₱</span>" . number_format($row['purchased_price'], 2) . "</td>";
                        echo "<td class='price-column'><span class='currency-symbol'>₱</span>" . number_format($row['selling_price'], 2) . "</td>";
                        echo "<td class='price-column'><span class='currency-symbol'>₱</span>" . number_format($row['total_price'], 2) . "</td>";
                        echo "<td class='price-column " . ($profit >= 0 ? 'price-positive' : 'price-negative') . "'><span class='currency-symbol'>₱</span>" . number_format($profit, 2) . "</td>";
                        echo "</tr>";
                    }

                    // Add total row
                    echo "<tr class='total-row'>";
                    echo "<td colspan='8' style='text-align: right'><strong>Total Profit:</strong></td>";
                    echo "<td class='price-column " . ($totalProfit >= 0 ? 'price-positive' : 'price-negative') . "'><span class='currency-symbol'>₱</span>" . number_format($totalProfit, 2) . "</td>";
                    echo "</tr></tbody>";
                    echo "</table>";
                } else {
                    echo "<p class='no-sales'>No sales data available.</p>";
                }
                ?>
                <div class="button-group">
                    <a href="generate_sales.php" class="btn btn-primary mt-3">Generate Report</a>
                    <button class="btn btn-success mt-3" onclick="generatePDF()">Download PDF</button>
                    <button class="btn btn-info mt-3" onclick="window.print()">Print Report</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function generatePDF() {
            // Redirect to a PHP script that generates the PDF
            window.location.href = 'generate_pdf.php'; // Create this script to handle PDF generation
        }
    </script>
</body>

</html>
