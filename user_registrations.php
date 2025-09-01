<?php
// Establish database connection
include 'conn.php';

// Start the session and get the user ID
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Query to retrieve events registered by the user with necessary details
$sql = "
    SELECT showcase.showcase_id, showcase.title, showcase.date, registration.pictures, registration.status, registration.payment, registration.denial_reason
    FROM showcase 
    INNER JOIN registration ON showcase.showcase_id = registration.showcase_id
    WHERE registration.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($conn->error) {
    echo "SQL Error: " . $conn->error;
    exit;
}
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

    <title>My Registered Events</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <!-- Bootstrap CSS from CDN -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }

        .container {
            margin-top: 2rem;
            margin-bottom: 2rem;
            padding: 0 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .page-header h2 {
            margin: 0;
            color: #4e73df;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-container {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8f9fc;
            border-top: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            padding: 1rem;
            vertical-align: middle;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .event-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin: 5px;
            transition: transform 0.2s ease;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .event-image:hover {
            transform: scale(1.05);
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
            padding: 8px;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background-color: #f6c23e;
            color: white;
        }

        .status-approved {
            background-color: #1cc88a;
            color: white;
        }

        .status-denied {
            background-color: #e74a3b;
            color: white;
        }

        .denial-reason {
            margin-top: 0.5rem;
            padding: 0.75rem;
            background-color: #fff3f3;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .contact-info {
            margin-top: 0.5rem;
            color: #4e73df;
            font-size: 0.9rem;
        }

        /* Modal improvements */
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.5rem 2rem rgba(0,0,0,0.2);
        }

        .modal-header {
            background-color: #4e73df;
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1rem 1.5rem;
        }

        .modal-header .btn-close {
            color: white;
            opacity: 1;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-body img {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .page-header, .table-container {
                padding: 1rem;
            }

            .table td, .table th {
                padding: 0.75rem;
            }

            .event-image {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>

<body>

    <!-- Include the user sidebar -->
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'user_navbar.php'; ?>
            <div id="content-wrapper" class="d-flex flex-column">
                <div>
                    <div class="container">

                        <div class="page-header">
                            <h2><i class="fas fa-calendar-check me-2"></i>My Registered Events</h2>
                        </div>
                        <div class="table-container">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Image Uploaded</th>
                                            <th>Event Title</th>
                                            <th>Date</th>
                                            <th>Payment</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Check if there are any events
                                        if ($result->num_rows > 0) {
                                            // Loop through each event and display it
                                            while ($row = $result->fetch_assoc()) {
                                                $pictures = json_decode($row['pictures'], true);

                                                // If the status is empty (not accepted by admin), set it to "Pending"
                                                if (empty($row['status'])) {
                                                    $row['status'] = "Pending";
                                                } elseif ($row['status'] === "Denied") {
                                                    $denial_reason = $row['denial_reason'] ?? "No reason provided"; // Assuming 'denial_reason' is a field in your database
                                                }
                                        ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                        // Check if there are pictures
                                                        if (!empty($pictures)) {
                                                            echo '<div class="image-grid">';
                                                            // Loop through each picture and display it
                                                            foreach ($pictures as $picture) {
                                                                echo '<img src="uploads/' . htmlspecialchars($picture) . '" class="event-image" alt="Event Picture" onclick="openModal(this.src)">';
                                                            }
                                                            echo '</div>';
                                                        } else {
                                                            // Output a placeholder image if no picture is available
                                                            echo '<span class="text-muted">No images available</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                                                    <td>
                                                        <?php
                                                        // Check if there is an uploaded payment proof for this event
                                                        if (!empty($row['payment'])) {
                                                            // Output the uploaded payment proof image
                                                            echo '<img src="uploads/' . htmlspecialchars($row['payment']) . '" class="event-image" alt="Payment Proof" onclick="openModal(this.src)">';
                                                        } else {
                                                            // Display a message if no payment proof is uploaded
                                                            echo '<span class="text-muted">No payment proof uploaded</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                                            <?php echo htmlspecialchars($row['status']); ?>
                                                        </span>
                                                        <?php if ($row['status'] === "Denied"): ?>
                                                            <div class="denial-reason">
                                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                                <?php echo htmlspecialchars($denial_reason); ?>
                                                            </div>
                                                            <div class="contact-info">
                                                                <i class="fas fa-info-circle me-1"></i>
                                                                Contact the organizer to resolve this issue
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>

                                                </tr>
                                        <?php
                                            }
                                        } else {
                                            // No events found
                                            echo '<tr><td colspan="5" class="text-center py-4">';
                                            echo '<div class="text-muted">';
                                            echo '<i class="fas fa-calendar-times fa-3x mb-3"></i>';
                                            echo '<p>No registered events found</p>';
                                            echo '</div>';
                                            echo '</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for displaying full-size images -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Full Size Image" class="img-fluid" style="max-height: 80vh;">
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(imageSrc) {
            const modalImage = document.getElementById('modalImage');
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            
            modalImage.src = imageSrc;
            imageModal.show();
        }
    </script>
</body>

</html>

<?php
// Close database connection
$conn->close();
?>
