<?php
include 'conn.php';

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Check if event_id is provided
if (!isset($_GET['event_id'])) {
    header("Location: event_winners.php");
    exit();
}

$event_id = mysqli_real_escape_string($conn, $_GET['event_id']);

// Get event details
$event_query = "SELECT * FROM showcase WHERE showcase_id = '$event_id'";
$event_result = mysqli_query($conn, $event_query);
$event = mysqli_fetch_assoc($event_result);

// Get winners with concatenated award names
$winners_query = "SELECT w.winner_name, w.category, GROUP_CONCAT(ca.award_name SEPARATOR ', ') AS awards 
                 FROM winners w 
                 JOIN category_awards ca ON w.award_id = ca.award_id 
                 WHERE w.showcase_id = '$event_id'
                 GROUP BY w.winner_name, w.category";
$winners_result = mysqli_query($conn, $winners_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Winners - <?php echo htmlspecialchars($event['title']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <style>
        body {
            background-color: #f4f7fa;
            /* Light background for a modern look */
            font-family: 'Arial', sans-serif;
            /* Modern font */
        }

        .event-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .event-image {
            width: 70%;
            /* Adjusted width for a more balanced look */
            max-height: 250px;
            /* Reduced max height */
            object-fit: cover;
            border-radius: 10px;
            /* Slightly increased border radius */
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Added shadow for depth */
        }

        .winners-table {
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            /* Rounded corners */
            overflow: hidden;
            /* To apply border radius to the table */
        }

        .table th,
        .table td {
            vertical-align: middle;
            /* Centered content */
            padding: 15px;
            /* Increased padding for better spacing */
        }

        .table th {
            background-color: #007bff;
            /* Bootstrap primary color */
            color: white;
            /* White text for contrast */
        }

        .back-button {
            margin-bottom: 20px;
            background-color: #28a745;
            /* Green button */
            border: none;
            /* No border */
            color: white;
            /* White text */
            padding: 10px 20px;
            /* Padding for button */
            border-radius: 5px;
            /* Rounded button */
            transition: background-color 0.3s;
            /* Smooth transition */
        }

        .back-button:hover {
            background-color: #218838;
            /* Darker green on hover */
        }

        .no-winners {
            text-align: center;
            padding: 20px;
            background: #ffffff;
            /* White background for contrast */
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Added shadow */
        }
    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'user_navbar.php'; ?>

            <div class="container mt-4">
                <a href="event_winners.php" class="btn btn-primary back-button">
                    <i class="fas fa-arrow-left"></i> Back to Events
                </a>

                <div class="event-header">
                    <img src="<?php echo $event['image']; ?>" alt="Event Image" class="event-image">
                    <h1><?php echo htmlspecialchars($event['title']); ?></h1>
                    <p class="text-muted">
                        <i class="fas fa-calendar-alt"></i>
                        <?php echo date('F d, Y', strtotime($event['date'])); ?>
                    </p>
                </div>

                <?php if (mysqli_num_rows($winners_result) > 0) { ?>
                    <table class="table table-striped table-hover winners-table">
                        <thead class="table-dark">
                            <tr>
                                <th>Winner Name</th>
                                <th>Category</th>
                                <th>Award</th>
                                <th>Event Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($winner = mysqli_fetch_assoc($winners_result)) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($winner['winner_name']); ?></td>
                                    <td><?php echo htmlspecialchars($winner['category']); ?></td>
                                    <td><?php echo htmlspecialchars($winner['awards']); ?></td>
                                    <td><?php echo date('F d, Y', strtotime($event['date'])); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <div class="no-winners">
                        <i class="fas fa-info-circle"></i>
                        No winners announced yet for this event.
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php include 'footer.php'; ?>
    </div>

   
</body>

</html>