<?php
include 'conn.php'; // Include your database connection file
// Check if orders have been processed in this session
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];


// Handle form submission for adding new events
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stageNumber = $_POST['stageNumber'];
        $phase = $_POST['stagePhase'];
        $details = $_POST['stageDetails'];

        // Ensure the directory exists
        $targetDir = 'uploads/flowerhorn/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true); // Create the directory with appropriate permissions
        }

        // Handle image upload to the flowerhorn directory
        $imagePath = $targetDir . basename($_FILES['stageImage']['name']);
        if (move_uploaded_file($_FILES['stageImage']['tmp_name'], $imagePath)) {
            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO timeline_events_v2 (stage_number, phase, image_path, details) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $stageNumber, $phase, $imagePath, $details);

            // Execute the statement
            if ($stmt->execute()) {
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }

            $stmt->close();
        } else {
            echo "<script>alert('Error uploading image.');</script>";
        }
    }
}

// Fetch all timeline events ordered by stage number (ascending)
$result = $conn->query("SELECT * FROM timeline_events_v2 ORDER BY stage_number ASC");
$events = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Flowerhorn Breeding</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
            /* Indicate that the event is clickable */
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
            transition: opacity 0.3s ease;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 10px;
            border: 1px solid #888;
            width: 50%;
            max-height: 80vh;
            overflow-y: auto;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Styles for the Add Stage form */
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            /* Include padding and border in element's total width and height */
        }

        textarea {
            height: 150px;
            /* Increase the height of the textarea */
            resize: vertical;
            /* Allow vertical resizing */
        }

        button {
            background-color: #4CAF50;
            /* Green */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 10px 0;
            /* Add margin for spacing */
        }

        button:hover {
            background-color: #45a049;
            /* Darker green */
        }

        #modalImage {
            max-width: 50%;
            /* Ensure the image does not exceed the modal width */
            max-height: 60vh;
            /* Limit the height of the image */
            object-fit: contain;
            /* Maintain aspect ratio */
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column" style="background-color: #eefafd;">
        <!-- Main Content -->
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="container">
                <h1>Flowerhorn Breeding</h1>

                <!-- Button to Open the Modal for Adding New Stage -->
                <button class="btn btn-primary mb-3" onclick="document.getElementById('addStageModal').style.display='block'" class="mb-3">Add New Stage</button>

                <!-- Modal for Adding New Stage -->
                <div id="addStageModal" class="modal">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <h2>Add New Stage</h2>
                            <form id="addStageForm" enctype="multipart/form-data" method="POST">
                                <input type="hidden" name="action" value="add">
                                <input type="number" name="stageNumber" placeholder="Stage Number" required min="1">
                                <input type="text" name="stagePhase" placeholder="Phase" required>
                                <input type="file" name="stageImage" accept="image/*" required>
                                <textarea name="stageDetails" placeholder="Description" required maxlength="1500"></textarea>
                                <button type="submit">Add Stage</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="timeline">
                    <?php foreach ($events as $event): ?>
                        <div class="event" onclick="openModal('<?php echo addslashes(htmlspecialchars($event['phase'])); ?>', '<?php echo addslashes(htmlspecialchars($event['details'])); ?>', '<?php echo htmlspecialchars($event['image_path']); ?>')">
                            <h3>
                                Stage <?php echo htmlspecialchars($event['stage_number']); ?>: <?php echo htmlspecialchars($event['phase']); ?>
                            </h3>
                            <img src="<?php echo htmlspecialchars($event['image_path']); ?>" alt="Event Image" style="max-width: 100%; height: auto; max-height: 200px; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal for displaying event details -->
    <div id="eventModal" class="modal">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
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
            document.getElementById('addStageModal').style.display = 'none'; // Close the add stage modal
        }

        // Close the modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target == document.getElementById('eventModal') || event.target == document.getElementById('addStageModal')) {
                closeModal();
            }
        }
    </script>
</body>

</html>