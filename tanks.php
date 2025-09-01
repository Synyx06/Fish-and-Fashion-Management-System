<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Handle tank addition through AJAX request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tank_id'])) {
    $tank_id = $_POST['tank_id'];
    $tank_size = $_POST['tank_size'];
    $tank_category = $_POST['tank_category'];

    // Prepare the insert statement for the tanks table
    $stmt = $conn->prepare("INSERT INTO tanks (tank_number, tank_size, tank_category) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $tank_id, $tank_size, $tank_category);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Tank added successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to add tank: " . $conn->error]);
    }
    $stmt->close();
    exit();
}

// Fetch all tanks from the tanks table
$stmt = $conn->prepare("SELECT tank_number, tank_size, tank_category FROM tanks ORDER BY tank_number ASC");
$stmt->execute();
$result = $stmt->get_result();
$tanks = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tank Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-sm-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="container mt-5">
                <h2>Tank Management</h2>

                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addTankModal">
                    Add New Tank
                </button>

                <h4 class="mt-5">Existing Tanks</h4>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>Tank Number</th>
                            <th>Tank Size</th>
                            <th>Tank Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tanks as $tank) : ?>
                            <tr>
                                <td><?= htmlspecialchars($tank['tank_number']); ?></td>
                                <td><?= htmlspecialchars($tank['tank_size']); ?></td>
                                <td><?= htmlspecialchars($tank['tank_category']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Tank Modal -->
    <div class="modal fade" id="addTankModal" tabindex="-1" aria-labelledby="addTankModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTankModalLabel">Add New Tank</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addTankForm">
                        <div class="form-group">
                            <label for="tank_id">Tank Number</label>
                            <input type="text" class="form-control" id="tank_id" name="tank_id" required>
                        </div>
                        <div class="form-group">
                            <label for="tank_size">Tank Size</label>
                            <select class="form-control" id="tank_size" name="tank_size" required>
                                <option value="S">Small</option>
                                <option value="M">Medium</option>
                                <option value="L">Large</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tank_category">Tank Category</label>
                            <select class="form-control" id="tank_category" name="tank_category" required>
                                <option value="Guppy">Guppy</option>
                                <option value="Flowerhorn">Flowerhorn</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Add Tank</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            // Handle form submission with AJAX
            $('#addTankForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: '', // Current page to handle the PHP POST request
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Close the modal
                            $('#addTankModal').modal('hide');
                            // Show success alert
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload the page to show the updated list of tanks
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>

<?php
$conn->close();
?>