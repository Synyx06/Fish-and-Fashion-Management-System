<?php
// Include FPDF library
require_once('fpdf/fpdf.php'); // Ensure the path is correct

// Database connection
include 'conn.php'; // Make sure this file contains your database connection code

// Get start and end dates from query parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Fetch sales report data based on the date range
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

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

$totalProfit = 0; // Initialize total profit variable

// Create a new PDF document with A4 size
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->SetMargins(10, 10, 10); // Set margins
$pdf->AddPage();

// Add logo
$pdf->Image('logos.png', 10, 10, 30); // Adjust path and size as needed
$pdf->Ln(40); // Move below the logo

// Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Sales Report', 0, 1, 'C');
$pdf->Ln(10); // Line break

// Column headers
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(20, 10, 'Order ID', 1);
$pdf->Cell(30, 10, 'Order Date', 1);
$pdf->Cell(40, 10, 'Customer Name', 1);
$pdf->Cell(40, 10, 'Product Name', 1);
$pdf->Cell(20, 10, 'Total Qty', 1);
$pdf->Cell(30, 10, 'Purchased Price', 1);
$pdf->Cell(30, 10, 'Selling Price', 1);
$pdf->Cell(30, 10, 'Total Price', 1);
$pdf->Cell(30, 10, 'Profit', 1);
$pdf->Ln();

// Data rows
$pdf->SetFont('Arial', '', 10);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $totalQuantity = $row['total_quantity'];
        $purchasedPrice = $row['purchased_price'];
        $sellingPrice = $row['selling_price'];
        $totalPrice = $row['total_price'];

        // Calculate profit
        $profit = $totalPrice - ($purchasedPrice * $totalQuantity);
        $totalProfit += $profit; // Accumulate total profit

        $pdf->Cell(20, 10, $row['order_id'], 1);
        $pdf->Cell(30, 10, $row['order_date'], 1);
        $pdf->Cell(40, 10, $row['customer_name'], 1);
        $pdf->Cell(40, 10, $row['product_name'], 1);
        $pdf->Cell(20, 10, $totalQuantity, 1);
        $pdf->Cell(30, 10, number_format($purchasedPrice, 2), 1); // Format as currency
        $pdf->Cell(30, 10, number_format($sellingPrice, 2), 1); // Format as currency
        $pdf->Cell(30, 10, number_format($totalPrice, 2), 1); // Format as currency
        $pdf->Cell(30, 10, number_format($profit, 2), 1); // Format as currency
        $pdf->Ln();
    }
    // Total profit row
    $pdf->Cell(0, 10, 'Total Profit: ' . number_format($totalProfit, 2), 0, 1, 'R'); // Format as currency
} else {
    $pdf->Cell(0, 10, 'No sales data available.', 0, 1, 'C');
}

// Output the PDF
$pdf->Output('D', 'sales_report.pdf'); // Download the PDF
?> 