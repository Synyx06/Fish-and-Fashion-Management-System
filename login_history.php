<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "sample");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select logged-in users
$sql = "SELECT login_history.login_time, users.username 
        FROM login_history 
        INNER JOIN users ON login_history.user_id = users.user_id";

$result = $conn->query($sql);

// Check if the query was successful
if ($result->num_rows > 0) {
    // Open the file in write mode
    $file = fopen("log_history.txt", "w");

    // Write the header to the file
    fwrite($file, "Username\tLogin Time\n");

    // Loop through the query results and write each row to the file
    while ($row = $result->fetch_assoc()) {
        $line = $row["username"] . "\t" . $row["login_time"] . "\n";
        fwrite($file, $line);
    }

    // Close the file
    fclose($file);

    echo "Login history has been saved to log_history.txt.";
} else {
    echo "No users are currently logged in.";
}

// Close the database connection
$conn->close();
?>
