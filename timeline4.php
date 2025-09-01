<?php
session_start();
include 'conn.php';

// Fetch all timeline events ordered by stage number (ascending)
$result = $conn->query("SELECT * FROM timeline_events_v2 ORDER BY stage_number ASC");
$events = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <title>Timeline</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .event {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            cursor: pointer;
        }

        .event img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 50%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.7);
            padding-top: 20px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            max-height: 80vh;
            overflow-y: auto;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <?php include 'user_navbar.php'; ?>

        <div class="container">
            <h1>Timeline</h1>

            <div class="timeline mt-5">
                <?php foreach ($events as $event): ?>
                    <div class="event" onclick="openModal('<?php echo addslashes(htmlspecialchars($event['phase'])); ?>', '<?php echo addslashes(htmlspecialchars($event['details'])); ?>', '<?php echo htmlspecialchars($event['image_path']); ?>')">
                        <h3>Stage <?php echo htmlspecialchars($event['stage_number']); ?>: <?php echo htmlspecialchars($event['phase']); ?></h3>
                        <img src="<?php echo htmlspecialchars($event['image_path']); ?>" alt="Event Image" style="max-width: 100%; height: auto; max-height: 200px; object-fit: cover;">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Modal for displaying event details -->
        <div id="eventModal" class="modal">
            <div class="modal-content modal-lg"">
            <span class=" close" onclick="closeModal()">&times;</span>
                <h1 id="modalPhase"></h1>
                <img id="modalImage" src="" alt="Event Image" style="max-width: 100%; height: auto; border-radius: 5px;">
                <p id="modalDetails"></p>
            </div>
        </div>
    </div>
    <script>
        function openModal(phase, details, imagePath) {
            document.getElementById('modalPhase').innerText = phase;
            document.getElementById('modalDetails').innerText = details;
            document.getElementById('modalImage').src = imagePath;
            document.getElementById('eventModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('eventModal').style.display = 'none';
        }

        // Close the modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target == document.getElementById('eventModal')) {
                closeModal();
            }
        }
    </script>
</body>

</html>