<?php
session_start();
include 'conn.php';

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}
$username = $_SESSION['username'];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];
    $size = $_POST['size'];
    $quantity = intval($_POST['quantity']);

    // Insert the new fish inventory entry
    $sql = "INSERT INTO fish_inventory (category, size, quantity) VALUES ('$category', '$size', $quantity)";
    if ($conn->query($sql) === TRUE) {
        echo "New entry added successfully!<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch current inventory
$sql = "SELECT * FROM fish_inventory";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fish Inventory</title>
</head>

<body>

    <h2>Add Fish to Inventory</h2>
    <form method="post" action="">
        <label for="category">Category:</label>
        <select name="category" id="category" required>
            <option value="Guppy">Guppy</option>
            <option value="Flowerhorn">Flowerhorn</option>
        </select><br><br>

        <label for="size">Size:</label>
        <select name="size" id="size" required>
            <option value="Small">Small</option>
            <option value="Medium">Medium</option>
            <option value="Large">Large</option>
        </select><br><br>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required><br><br>

        <input type="submit" value="Add to Inventory">
    </form>

    <h2>Available Tanks</h2>
    <table border="1">
        <tr>
            <th>Category</th>
            <th>Size</th>
            <th>Quantity</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["category"] . "</td><td>" . $row["size"] . "</td><td>" . $row["quantity"] . "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No tanks available</td></tr>";
        }
        $conn->close();
        ?>
    </table>

</body>

</html>