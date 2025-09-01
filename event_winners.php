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
// Fetch all events
$query = "SELECT * FROM showcase ORDER BY date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Winners</title>
    <link rel="stylesheet" href="style.css">
    <!-- Remove duplicate Bootstrap links and use only Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Keep your Font Awesome -->
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <style>
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .event-card {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .event-card h2 {
            color: #2c3e50;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .event-card p {
            color: #666;
            margin-bottom: 8px;
        }

        .event-date {
            color: #2980b9;
            font-weight: 500;
        }

        .winners-table {
            width: 100%;
            margin-top: 20px;
        }

        .winners-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .modal-title {
            color: #2c3e50;
            font-weight: 600;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 30px;
            text-align: center;
        }

        .event-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .modal-event-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <?php include 'user_navbar.php'; ?>
            <!-- Topbar -->

            <div id="content-wrapper" class="d-flex flex-column">
                <div>
                    <div class="container">
                        <h1>Event Winners</h1>

                        <div class="events-grid">
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <div class="event-card" onclick="window.location.href='show_winners.php?event_id=<?php echo $row['showcase_id']; ?>'">
                                    <img src="<?php echo $row['image']; ?>" alt="Event Image">
                                    <h2><?php echo $row['title']; ?></h2>
                                    <p class="event-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo date('F d, Y', strtotime($row['date'])); ?>
                                    </p>
                                    <p><i class="fas fa-trophy"></i> Click to view winners</p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'footer.php'; ?>
    </div>

    
</body>

</html>