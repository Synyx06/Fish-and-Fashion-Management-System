<?php
session_start();
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}


// Handle form submission for adding new events
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $stageNumber = $_POST['stageNumber'];
    $phase = $_POST['stagePhase'];
    $details = $_POST['stageDetails'];

    // Handle image upload
    $imagePath = 'uploads/' . basename($_FILES['stageImage']['name']);
    if (move_uploaded_file($_FILES['stageImage']['tmp_name'], $imagePath)) {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO timeline_events (stage_number, phase, image_path, details) VALUES (?, ?, ?, ?)");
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

// Fetch all timeline events ordered by stage number (ascending)
$result = $conn->query("SELECT * FROM timeline_events ORDER BY stage_number ASC");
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
    <title>Breeding Your Guppies</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
    <style>
        body {
            
            background-color: #e9ecef;
            margin: 0;
            color: #343a40;
        }

        .container {
            max-width: 900px;
            margin: auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .event {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background-color: #f8f9fa;
            transition: transform 0.2s;
        }

        .event:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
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
            transition: opacity 0.3s ease;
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
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .close {
            color: #007bff;
            float: right;
            font-size: 30px;
            font-weight: bold;
            transition: color 0.3s;
        }

        .close:hover,
        .close:focus {
            color: #0056b3;
            text-decoration: none;
            cursor: pointer;
        }

        /* Styles for the Add Stage form */
        form {
            background-color: #f8f9fa;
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
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: #007bff;
            outline: none;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 0;
            font-size: 16px;
            transition: background-color 0.3s;
            
        }

        button:hover {
            background-color: #0056b3;
        }

        #modalImage {
            max-width: 100%;
            max-height: 60vh;
            object-fit: contain;
            border-radius: 5px;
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
                <h1>Breeding Your Guppies</h1>

                <!-- Button to Open the Modal -->
                <button class="btn btn-primary" onclick="document.getElementById('addStageModal').style.display='block'">
                    Add New Stage</button>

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
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                        <span class="close" onclick="closeModal()">&times;</span>
                        <h1 id="modalPhase"></h1>
                        <img id="modalImage" src="" alt="Event Image" style="max-width: 100%; height: auto; border-radius: 5px;">
                        <p id="modalDetails"></p>
                    </div>
                </div>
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