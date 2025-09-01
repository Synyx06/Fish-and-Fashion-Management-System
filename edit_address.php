<?php
include 'conn.php'; // Include your database connection file
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user_id from session
$user_id = $_SESSION['user_id'];

// Fetch the current address for the user
$fetch_address_query = "SELECT * FROM addresses WHERE user_id = $user_id LIMIT 1";
$fetch_address_result = mysqli_query($conn, $fetch_address_query);
$address = mysqli_fetch_assoc($fetch_address_result);

if (!$address) {
    echo "Address not found.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle form submission
    $new_address_line1 = $_POST['address_line1'];
    $new_address_line2 = $_POST['address_line2'];
    $new_city = $_POST['city'];
    $new_state = $_POST['state'];

    // Update the address in the database
    $update_address_query = "UPDATE addresses SET address_line1 = '$new_address_line1', address_line2 = '$new_address_line2', city = '$new_city', state = '$new_state' WHERE user_id = $user_id";
    $update_address_result = mysqli_query($conn, $update_address_query);

    if ($update_address_result) {
        // Store the updated address in session
        $_SESSION['address'] = [
            'address_line1' => $new_address_line1,
            'address_line2' => $new_address_line2,
            'city' => $new_city,
            'state' => $new_state
        ];

        // Redirect back to order summary
        header("Location: order_summary.php");
        exit();
    } else {
        echo "Error updating address: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Address</title>
</head>

<body>
    <h1>Edit Address</h1>
    <form action="edit_address.php" method="post">
        <label for="address_line1">Address Line 1:</label><br>
        <input type="text" id="address_line1" name="address_line1" value="<?php echo htmlspecialchars($address['address_line1']); ?>"><br>

        <label for="address_line2">Address Line 2:</label><br>
        <input type="text" id="address_line2" name="address_line2" value="<?php echo htmlspecialchars($address['address_line2']); ?>"><br>

        <label for="city">City:</label><br>
        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($address['city']); ?>"><br>

        <label for="state">State:</label><br>
        <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($address['state']); ?>"><br>

        <input type="submit" value="Submit">
    </form>
</body>

</html>
