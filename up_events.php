<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Retrieve user_id from session
$user_id = $_SESSION['username'];
// Query to fetch data from showcase table
$query = "SELECT * FROM showcase ORDER BY date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Events</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.event-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    background: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.event-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 4px;
}

.event-card h2 {
    margin: 10px 0;
    color: #333;
}

.date {
    color: #666;
    font-style: italic;
}

.description {
    margin: 10px 0;
    line-height: 1.5;
}

.venue {
    color: #444;
    font-weight: bold;
}

.entry-fee {
    color: #2c5282;
    font-weight: bold;
    margin-top: 10px;
}

/* Modal styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    z-index: 1000;
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 20px;
    width: 80%;
    max-width: 800px;
    border-radius: 8px;
    position: relative;
    max-height: 80vh;
    overflow-y: auto;
}

.close {
    position: absolute;
    right: 20px;
    top: 10px;
    font-size: 28px;
    cursor: pointer;
}

.registrations-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.registrations-table th,
.registrations-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}

.registrations-table th {
    background-color: #f5f5f5;
}
    </style>
</head>
<body>
<?php include 'sidebar.html'; ?>

<div id="content-wrapper" class=" d-sm-flex flex-column" style="background-color: #eefafd;">
    <div id="content">
        <?php include 'navbar.php'; ?>
        
        <h1>Upcoming Events</h1>

        <div class="events-grid">
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <div class="event-card" onclick="showRegistrations('<?php echo $row['showcase_id']; ?>')">
                    <img src="<?php echo $row['image']; ?>" alt="Event Image">
                    <h2><?php echo $row['title']; ?></h2>
                    <p class="date"><?php echo date('F d, Y', strtotime($row['date'])); ?></p>
                    <p class="description"><?php echo $row['description']; ?></p>
                    <p class="venue">Venue: <?php echo $row['address']; ?></p>
                    <p class="entry-fee">Entry Fee: ₱<?php echo $row['entry_fee']; ?></p>
                </div>
            <?php } ?>
        </div>

        <!-- Modal -->
        <div id="registrationsModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Event Registrations</h2>
                <div id="registrationsContent"></div>
            </div>
        </div>

        <script>
        function showRegistrations(eventId) {
            fetch('get_registrations.php?event_id=' + eventId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('registrationsContent').innerHTML = data;
                    document.getElementById('registrationsModal').style.display = 'block';
                });
        }

        function closeModal() {
            document.getElementById('registrationsModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            let modal = document.getElementById('registrationsModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        </script>
    </div>
</div>

</body>
</html> 