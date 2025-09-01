<?php
session_start();
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Initialize filter variables
$filter_name = '';
$start_date = '';
$end_date = '';

// Check if the form is submitted for filtering
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $filter_name = $_POST['filter_name'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
}

// Query to fetch all products along with their categories, latest restock history, and total stocks sold
$sql = "SELECT p.product_id, p.product_name, p.quantity, p.category,
        (SELECT r.last_updated FROM restock_history r WHERE r.product_id = p.product_id ORDER BY r.last_updated DESC LIMIT 1) as last_updated,
        (SELECT r.quantity_added FROM restock_history r WHERE r.product_id = p.product_id ORDER BY r.last_updated DESC LIMIT 1) as quantity_added,
        COALESCE(SUM(s.total_quantity), 0) AS total_sold
        FROM products p 
        LEFT JOIN sales s ON p.product_id = s.product_id
        WHERE p.product_name LIKE ?";

if (!empty($start_date) && !empty($end_date)) {
    $sql .= " AND s.order_date BETWEEN ? AND ?";
}

$sql .= " GROUP BY p.product_id
          ORDER BY p.product_name";

$stmt = $conn->prepare($sql);
$filter_name = "%" . $filter_name . "%";

if (!empty($start_date) && !empty($end_date)) {
    $stmt->bind_param("sss", $filter_name, $start_date, $end_date);
} else {
    $stmt->bind_param("s", $filter_name);
}

$stmt->execute();
$result = $stmt->get_result();

// Query to fetch product names from the products table
$sql_products = "SELECT product_name FROM products";
$result_products = $conn->query($sql_products);

// Check if the query returned any results
$product_options = '';
if ($result_products->num_rows > 0) {
    while ($row = $result_products->fetch_assoc()) {
        $selected = ($row['product_name'] === $filter_name) ? 'selected' : '';
        $product_options .= "<option value='" . htmlspecialchars($row['product_name']) . "' $selected>" . htmlspecialchars($row['product_name']) . "</option>";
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
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            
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

        .inventory-report table,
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

        /* Add background color to even table rows */
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.html'; ?>

    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-sm-flex flex-column" style="background-color: #eefafd;">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar Navbar -->
            <?php include 'navbar.php'; ?>
            <div class="inventory-report col-md-11">
                <h2>Full Inventory Report</h2>

                <!-- Filter Form -->
                <form method="POST" action="" id="filterForm">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="filter_name">Product Name</label>
                            <select class="form-control" id="filter_name" name="filter_name" onchange="document.getElementById('filterForm').submit();">
                                <option value="">Select a product</option>
                                <option value="%">All Products</option>
                                <?php echo $product_options; ?>
                            </select>
                        </div>
                    </div>
                </form>

                <?php
                if ($result->num_rows > 0) {
                    echo "
                    <table>
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>In-Stock</th>
                                <th>Latest Restock Date</th>
                                <th>Restocked Quantity</th>
                            </tr>
                        </thead>
                        <tbody>";

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td><a href='javascript:void(0);' onclick='fetchRestockHistory(" . $row['product_id'] . ")'>" . htmlspecialchars($row["product_name"]) . "</a></td>
                            <td>" . htmlspecialchars($row["category"]) . "</td>
                            <td>" . htmlspecialchars($row["quantity"]) . "</td>
                            <td>" . ($row["last_updated"] ? htmlspecialchars($row["last_updated"]) : 'No Restock History') . "</td>
                            <td>" . ($row["quantity_added"] ? htmlspecialchars($row["quantity_added"]) : 'N/A') . "</td>
                        </tr>";
                    }

                    echo "</tbody></table>";
                } else {
                    echo "<p>No products found.</p>";
                }

                $conn->close();
                ?>
                <div class="button-group">
                    <a href="generate_inventory.php">
                        <button class="btn btn-primary mt-3">Generate Report</button>
                    </a>
                    <button class="btn btn-secondary mt-3" onclick="window.print()">Print Report</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal for Restock History -->
    <div class="modal fade" id="restockHistoryModal" tabindex="-1" role="dialog" aria-labelledby="restockHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="restockHistoryModalLabel">Restock History</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="restockHistoryContent">
                    <!-- Restock history will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Function to fetch restock history
        function fetchRestockHistory(productId) {
            $.ajax({
                url: 'fetch_restock_history.php', // New PHP file to fetch restock history
                type: 'GET',
                data: { product_id: productId },
                success: function(data) {
                    $('#restockHistoryContent').html(data);
                    $('#restockHistoryModal').modal('show');
                },
                error: function() {
                    alert('Error fetching restock history.');
                }
            });
        }
    </script>

</body>

</html>