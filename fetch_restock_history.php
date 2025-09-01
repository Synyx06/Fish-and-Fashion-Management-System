<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

$product_id = $_GET['product_id'] ?? null;

if ($product_id) {
    // Query to fetch restock history for the selected product
    $sql = "SELECT * FROM restock_history WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = "<table class='table'>
                <thead>
                    <tr>
                        <th>Last Updated</th>
                        <th>Quantity Added</th>
                    </tr>
                </thead>
                <tbody>";

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $output .= "<tr>
                        <td>" . htmlspecialchars($row["last_updated"]) . "</td>
                        <td>" . htmlspecialchars($row["quantity_added"]) . "</td>
                      </tr>";
        }
    } else {
        $output .= "<tr><td colspan='2'>No restock history found.</td></tr>";
    }

    $output .= "</tbody></table>";
    echo $output;
} else {
    echo "<p>Invalid product ID.</p>";
}

$conn->close();
?> 