<?php
// Function to add new auction
function addAuction($fish_name, $description, $starting_price, $start_date, $end_date, $picture) {
    include 'conn.php';

    // Validate dates
    $start_datetime = new DateTime($start_date);
    $end_datetime = new DateTime($end_date);
    $now = new DateTime();

    // Validate that start date is not in the past
    if ($start_datetime < $now) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Start date cannot be in the past'
                    });
                });
              </script>";
        return;
    }

    // Validate that end date is after start date
    if ($end_datetime <= $start_datetime) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'End date must be after start date'
                    });
                });
              </script>";
        return;
    }

    // Prepared statement - Removed created_at from the query
    $stmt = $conn->prepare("INSERT INTO auctions (fish_name, description, starting_price, start_date, end_date, picture) VALUES (?, ?, ?, ?, ?, ?)");

    // Bind parameters
    $stmt->bind_param("ssdsss", $fish_name, $description, $starting_price, $start_date, $end_date, $picture);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'New Auction Added successfully'
                    }).then(() => {
                        window.location.href = 'auctions.php';
                    });
                });
              </script>";
    } else {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: '" . $stmt->error . "'
                    });
                });
              </script>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}

// Check if form is submitted
if(isset($_POST['submit'])) {
    // Get and sanitize form data
    $fish_name = htmlspecialchars($_POST['fish_name']);
    $description = htmlspecialchars($_POST['description']);
    $starting_price = floatval($_POST['starting_price']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Validate starting price
    if ($starting_price <= 0) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Starting price must be greater than 0'
                    });
                });
              </script>";
        exit;
    }

    // File upload handling with validation
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['picture']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);

        if (!in_array(strtolower($filetype), $allowed)) {
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Please upload an image file (jpg, jpeg, png, gif)'
                        });
                    });
                  </script>";
            exit;
        }

        // Generate unique filename
        $new_filename = uniqid() . '.' . $filetype;
        $upload_path = "images/" . $new_filename;

        if (move_uploaded_file($_FILES['picture']['tmp_name'], $upload_path)) {
            // Add the auction with the new filename
            addAuction($fish_name, $description, $starting_price, $start_date, $end_date, $new_filename);
        } else {
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error uploading file'
                        });
                    });
                  </script>";
        }
    } else {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please select an image file'
                    });
                });
              </script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }

        .container {
            max-width: 800px; /* Adjusted width */
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"],
        input[type="datetime-local"] { /* Adjusted width */
            width: calc(100% - 22px); /* Adjusted width */
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .divider {
            width: calc(100% - 22px); /* Adjusted width */
            border-top: 1px solid #ccc;
            margin: 20px auto;
        }
    </style>
    <title>Add Auction</title>

</head>
<body>

<div class="container">
<a href="auctions.php" class="btn btn-primary">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
    <h2>Add New Auction</h2>
    <form method="post" action="" enctype="multipart/form-data">
        <label for="fish_name">Fish Name:</label><br>
        <input type="text" id="fish_name" name="fish_name" required><br>
        
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" required></textarea><br>
        
        <label for="starting_price">Start Price:</label><br>
        <input type="number" id="starting_price" name="starting_price" required><br>
        
        <label for="start_date">Start Date:</label><br>
        <input type="datetime-local" id="start_date" name="start_date" required><br>
        
        <label for="end_date">End Date:</label><br>
        <input type="datetime-local" id="end_date" name="end_date" required><br>
        
        <div class="divider"></div> <!-- Divider -->
        
        <label for="picture">Picture:</label><br>
        <input type="file" id="picture" name="picture"><br>
        
        <input type="submit" name="submit" value="Add Auction">
    </form>
</div>

<!-- Add this JavaScript code before the closing </body> tag -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to format date and time for datetime-local input
    function formatDateTime(date) {
        return date.getFullYear().toString() +
               '-' + (date.getMonth() + 1).toString().padStart(2, '0') +
               '-' + date.getDate().toString().padStart(2, '0') +
               'T' + date.getHours().toString().padStart(2, '0') +
               ':' + date.getMinutes().toString().padStart(2, '0');
    }

    // Get current date and time
    const now = new Date();
    
    // Set default start date to current time
    document.getElementById('start_date').value = formatDateTime(now);
    
    // Set default end date to 7 days from now (you can adjust this)
    const endDate = new Date(now);
    endDate.setDate(endDate.getDate() + 7); // Add 7 days
    document.getElementById('end_date').value = formatDateTime(endDate);

    // Add validation to ensure end date is after start date
    document.getElementById('end_date').addEventListener('change', function() {
        const startDate = new Date(document.getElementById('start_date').value);
        const selectedEndDate = new Date(this.value);
        
        if (selectedEndDate <= startDate) {
            alert('End date must be after start date');
            this.value = formatDateTime(endDate);
        }
    });

    document.getElementById('start_date').addEventListener('change', function() {
        const selectedStartDate = new Date(this.value);
        const endDateInput = document.getElementById('end_date');
        const selectedEndDate = new Date(endDateInput.value);
        
        if (selectedEndDate <= selectedStartDate) {
            // Automatically set end date to 7 days after new start date
            const newEndDate = new Date(selectedStartDate);
            newEndDate.setDate(newEndDate.getDate() + 7);
            endDateInput.value = formatDateTime(newEndDate);
        }
    });
});
</script>

</body>
</html>


