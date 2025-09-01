<?php
include 'conn.php';

session_start();
include 'conn.php'; // Include the database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user ID from session
$user_id = $_SESSION['user_id'];


// Query to retrieve future events posted by the admin
$current_date = date("Y-m-d");
$sql = "SELECT * FROM showcase WHERE date >= '$current_date'";
$result = $conn->query($sql);

// Query to retrieve events posted by the admin
$sql = "SELECT * FROM showcase";
$result = $conn->query($sql);

// Query to retrieve events posted by the admin, ordered by creation date in descending order
$sql = "SELECT * FROM showcase ORDER BY date DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Events</title>
    <link rel="stylesheet" href="style.css">
    <!-- Remove duplicate Bootstrap links and use only Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Keep your Font Awesome -->
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        .event-card {
            margin-bottom: 20px;
            height: 400px;
            transition: transform 0.2s;
        }

        .event-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .event-image {
            max-height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
        }

        .card-body {
            height: 100px;
            overflow: auto;
            background-color: #ffffff;
            border-radius: 0 0 0.5rem 0.5rem;
        }

        .card-title {
            color: #343a40;
        }

        .alert {
            background-color: #ffc107;
            color: #212529;
        }
    </style>
</head>

<body>

    <!-- Include the user sidebar -->
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <?php include 'user_navbar.php'; ?>
            <!-- Topbar -->


            <div id="content-wrapper" class="d-flex flex-column ">
                <div class="container">

                    <h2 class="mb-3">Showcase Events</h2>
                    <div>
                        <div class="row">
                            <?php
                            // Check if there are any events
                            if ($result->num_rows > 0) {
                                // Loop through each event and display it
                                while ($row = $result->fetch_assoc()) {
                            ?>
                                    <div class="col-md-4" style="margin-top: 20px;">
                                        <div class="card event-card">
                                            
                                            <?php
                                            // Check if there is an image
                                            if (!empty($row['image'])) {
                                                // Output the image using the new simplified code
                                                echo '<a href="event_details.php?showcase_id=' . $row['showcase_id'] . '"><img src="' . $row['image'] . '" alt="Event Image" class="card-img-top event-image"></a>';
                                            } else {
                                                // Output a placeholder image if no image is available
                                                echo '<a href="event_details.php?showcase_id=' . $row['showcase_id'] . '"><img src="placeholder.jpg" alt="No Image" class="card-img-top event-image"></a>';
                                            }
                                            ?>
                                        
                                        
                                            <div class="card-body">
                                                <h5 class="card-title" style="font-weight: bold;"><?php echo $row['title']; ?></h5>
                                                <p>Date: <?php echo $row['date']; ?></p>
                                                <p>Category: <?php echo $row['category']; ?></p>
                                            </div>

                                        </div>
                                    </div>

                            <?php
                                }
                            } else {
                                // No events found
                                echo '<div class="col-md-12"><div class="alert alert-warning" role="alert">No events found.</div></div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'footer.php'; ?>
    </div>
</body>

</html>

<?php
// Close database connection
$conn->close();
?>