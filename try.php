<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $conn = new mysqli("localhost", "root", "", "sample");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if name and tanks are set in the POST data
    if (isset($_POST['name']) && isset($_POST['tanks'])) {
        // Retrieve form data
        $name = $_POST['name'];
        $tanks = $_POST['tanks'];

        // Prepare SQL statement to insert data into the database
        $sql = "INSERT INTO registration (name, tanks) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $tanks);

        // Execute SQL statement
        if ($stmt->execute()) {
            // If data insertion is successful
            $registration_id = $stmt->insert_id;

            // Upload pictures if provided
            if (!empty($_FILES['pictures']['name'][0])) {
                $target_dir = "uploads/";
                $file_names = array();

                // Loop through each uploaded file
                foreach ($_FILES['pictures']['name'] as $key => $file_name) {
                    $target_file = $target_dir . basename($_FILES["pictures"]["name"][$key]);
                    if (move_uploaded_file($_FILES["pictures"]["tmp_name"][$key], $target_file)) {
                        // If file upload is successful, store the file name in the database
                        $file_names[] = $file_name;
                    } else {
                        echo "Sorry, there was an error uploading your file.";
                    }
                }

                // Update the database with the file names
                $file_names_json = json_encode($file_names);
                $sql_update = "UPDATE registration SET pictures = ? WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("si", $file_names_json, $registration_id);
                $stmt_update->execute();
            }

            echo "Registration successful!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        // Close database connection
        $stmt->close();
    } else {
        // If name or tanks are not set, display an error message
        echo "Error: Name and tanks are required.";
    }

    $conn->close();
} 


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <h2>Registration Form</h2>
    <form action="registration_process.php" method="POST" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="tanks">Number of Tank Reserves:</label>
        <input type="number" id="tanks" name="tanks" required><br><br>

        <label for="pictures">Pictures (if more than 1 tank):</label>
        <input type="file" id="pictures" name="pictures[]" multiple><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>

