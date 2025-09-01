<?php
include 'conn.php';

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Check if the showcase_id parameter is set in the URL
if (isset($_GET['showcase_id'])) {
    $showcase_id = $_GET['showcase_id'];

    // Query to retrieve event details based on the showcase_id
    $sql = "SELECT * FROM showcase WHERE showcase_id = $showcase_id";
    $result = $conn->query($sql);

    // Check if the event exists
    if ($result->num_rows > 0) {
        // Fetch the event details
        $row = $result->fetch_assoc();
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

            <title>Tables</title>

            <link rel="stylesheet" href="bootstrap/bootstrap.css">
            <link rel="stylesheet" href="css/bootstrap.css">
            <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
            <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

            <!-- Custom fonts for this template-->
            <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
            <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

            <!-- Custom styles for this template-->
            <link href="css/sb-admin-2.min.css" rel="stylesheet">
            <title>Event Details</title>
            <!-- Bootstrap CSS -->
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
            <style>
                body {
                    font-family: 'Nunito', sans-serif;
                    background-color: #f8f9fa;
                }


                .card {
                    border: none;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                }

                .card-img-top {
                    max-height: 350px;
                    max-width: 100%;
                    object-fit: cover;
                }

                .btn-primary,
                .btn-danger {
                    border-radius: 20px;
                    padding: 10px 20px;
                }

                h2 {
                    font-weight: 600;
                }

                .list-group-item {
                    border: none;
                }
            </style>
        </head>

        <body>
            <?php include 'user_sidebar.html'; ?>
            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">
                    <?php include 'user_navbar.php'; ?>

                    <div class="container">
                        <a href="user_events.php" class="btn btn-primary">
                            <i class="fa-solid fa-arrow-left"></i></a>
                        <h2>Event Details</h2>
                        <div class="card" style="width: 400px;">
                            <?php
                            // Check if there is an image
                            if (!empty($row['image'])) {
                                // Output the image using base64 encoding
                                echo '<img src="' . $row['image'] . '" class="card-img-top" alt="Event Image">';
                            } else {
                                // Output a placeholder image if no image is available
                                echo '<img src="placeholder.jpg" class="card-img-top" alt="No Image">';
                            }
                            ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $row['title']; ?></h5>
                                <p class="card-text"><?php echo $row['description']; ?></p>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Date: <?php echo $row['date']; ?></li>
                                    <li class="list-group-item">Address: <?php echo $row['address']; ?></li>
                                    <li class="list-group-item">Entry Fee: <?php echo $row['entry_fee']; ?></li>
                                    <li class="list-group-item">Category: <?php echo $row['category']; ?></li>
                                </ul>
                                <a href="registration.php?showcase_id=<?php echo $row['showcase_id']; ?>" class="btn btn-danger <?php echo (strtotime($row['date']) < strtotime(date("Y-m-d"))) ? 'disabled' : ''; ?>">Register</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </body>

        </html>
<?php
    } else {
        // Event not found
        echo "Event not found.";
    }
} else {
    // Error: showcase_id parameter is not set
    echo "Error: Showcase ID parameter is missing.";
}

// Close database connection
$conn->close();
?>