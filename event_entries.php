<?php

session_start();
include 'conn.php'; // Include your database connection

$name = "Fins"; // Default value for name

// Check if the admin_id is set in the session
if (isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];

    // Fetch the admin's name from the database
    $sql = "SELECT name,profile_picture FROM admin WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($name, $profile_picture);
    $stmt->fetch();
    $stmt->close(); // Close the statement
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

    <title>Entries</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
        }

        section {
            padding: 20px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            color: #333;
        }

        th {
            background-color: #D2D7D8;
        }

        tr:nth-child(even) {
            background-color: #D2D7D8;
        }

        .no-entries {
            color: #888;
            font-style: italic;
        }

        .event-image {
            width: 50%;
            height: auto;
            display: block;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>

    <div id="content-wrapper" class=" d-sm-flex flex-column" style="background-color: #eefafd;">
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="container">
                <a href="showcase.php" class="btn btn-primary">
                    <i class="fa-solid fa-arrow-left"></i></a> <span>
                    Back to Events
                </span>
                <?php

                include 'conn.php';

                if (!isset($_GET['showcase_id'])) {
                    die("Event ID is missing.");
                }

                $showcase_id = $_GET['showcase_id'];

                // Fetch entries in the cat table to check if the entry exists
                $existing_entries_stmt = $conn->prepare("SELECT registration_id FROM cat");
                $existing_entries_stmt->execute();
                $existing_entries_result = $existing_entries_stmt->get_result();
                $existing_entries = [];
                while ($entry = $existing_entries_result->fetch_assoc()) {
                    $existing_entries[] = $entry['registration_id'];
                }

                $stmt = $conn->prepare("SELECT * FROM showcase WHERE showcase_id = ?");
                $stmt->bind_param("i", $showcase_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo "<h1 class='mt-3'> " . $row['title'] . "</h1>";

                    $registrations_stmt = $conn->prepare("
                        SELECT r.*, u.name AS user_name, u.phone_number, r.payment AS payment_image 
                            FROM registration r 
                            JOIN users u ON r.user_id = u.user_id 
                            WHERE r.showcase_id = ?
                    ");
                    $registrations_stmt->bind_param("i", $showcase_id);
                    $registrations_stmt->execute();
                    $registrations_result = $registrations_stmt->get_result();

                    if ($registrations_result->num_rows > 0) {
                        echo "<table id='entriesTable'>";
                        echo "<thead><tr><th>ID</th><th>Name</th><th>Phone Number</th><th>Category</th><th>Pictures</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>";
                        echo "<tbody>";
                        while ($registration_row = $registrations_result->fetch_assoc()) {
                            $registration_id = $registration_row['registration_id'];
                            $is_existing = in_array($registration_id, $existing_entries);

                            // Fetch the category for this registration
                            $category_query = $conn->prepare("SELECT category FROM registration WHERE registration_id = ?");
                            $category_query->bind_param("i", $registration_id);
                            $category_query->execute();
                            $category_query->bind_result($category);
                            $category_query->fetch();
                            $category_query->close();

                            echo "<tr class='entryRow' data-id='" . $registration_id . "'>";
                            echo "<td>" . $registration_id . "</td>";
                            echo "<td>" . $registration_row['name'] . "</td>";
                            echo "<td>" . $registration_row['phone_number'] . "</td>";
                            echo "<td>" . $category . "</td>";  // Added category column

                            echo '<td>';
                            if (!empty($registration_row['pictures'])) {
                                $pictures = json_decode($registration_row['pictures'], true);
                                foreach ($pictures as $picture) {
                                    echo '<img src="uploads/' . $picture . '" class="event-image" alt="User Uploaded Picture" data-toggle="modal" data-target="#imageModal" data-img="uploads/' . $picture . '">';
                                }
                            } else {
                                echo 'No pictures uploaded';
                            }
                            echo '</td>';

                            echo '<td>';
                            // Allow admin to view payment image
                            if (isset($_SESSION['admin_id'])) { // Check if the user is an admin
                                echo '<img src="payment/' . $registration_row['payment'] . '" class="event-image" alt="Payment Image" data-toggle="modal" data-target="#imageModal" data-img="payment/' . $registration_row['payment'] . '">';
                            } else {
                                echo 'Payment image is not available for non-admin users.';
                            }
                            echo '</td>';

                            $status = $registration_row['status'];
                            echo "<td class='status-cell'>";
                            echo "<select name='status' class='status-select' data-id='" . $registration_id . "' " . ($status == "Accepted" ? "disabled" : "") . ">";
                            echo "<option value='Pending'" . ($status == "Pending" ? " selected" : "") . ">Pending</option>";
                            echo "<option value='Accepted'" . ($status == "Accepted" ? " selected" : "") . ">Accepted</option>";
                            echo "<option value='Denied'" . ($status == "Denied" ? " selected" : "") . ">Denied</option>";
                            echo "</select>";
                            echo "</td>";

                            // Assuming you've fetched the existing tanks from the cat table
                            // Determine available tanks based on the category and check for unassigned tanks
                            $tank_query = $conn->prepare("
SELECT tank_id, tank_number 
FROM tanks 
WHERE tank_category = ? 
AND tank_id NOT IN (
    SELECT tank_id FROM cat WHERE tank_id IS NOT NULL
)
");
                            $tank_query->bind_param("s", $category);  // Bind the category
                            $tank_query->execute();
                            $tank_query->bind_result($tank_id, $tank_number);

                            // Collect all available tanks for this category
                            $available_tanks = [];
                            while ($tank_query->fetch()) {
                                $available_tanks[$tank_id] = $tank_number;
                            }
                            $tank_query->close();

                             // Begin the HTML output for the form
                             echo "<td>
                             <form method='post' action='add_tanks.php' class='add-tanks-form'>
                             <input type='hidden' name='registration_id' value='" . $registration_id . "'>
                             <input type='hidden' name='tank_category' value='" . $category . "'> <!-- Auto-fetched category -->
                             <select name='tank_id' class='tank-select mb-1' " . ($is_existing ? "disabled" : "") . ">
                                 <option value=''>Select a Tank</option>";
                             
                                                         // Populate the dropdown with available tanks
                                                         foreach ($available_tanks as $tank_id => $tank_number) {
                                                             echo "<option value='$tank_id'>Tank $tank_number</option>";
                                                         }
                             
                                                         echo "  </select>
                             <br>
                             <button type='submit' class='btn btn-primary' " . ($is_existing || $registration_row['status'] === 'Denied' ? "disabled" : "") . ">Add</button>
                             </form>
                             </td>";


                            echo "</tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p class='no-entries'>No entries found for this event.</p>";
                    }
                } else {
                    echo "<p class='no-entries'>Event not found.</p>";
                }

                $stmt->close();
                $conn->close();
                ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="path/to/bootstrap.bundle.js"></script>
    <script>
        $(document).ready(function() {
            $('.status-select').change(function() {
                var registrationId = $(this).data('id');
                var newStatus = $(this).val();
                
                // Show or hide the denial reason input based on the selected status
                if (newStatus === 'Denied') {
                    Swal.fire({
                        title: 'Select a reason for denial',
                        input: 'select',
                        inputOptions: {
                            '': '',
                            'payment_unsuccessful': 'Payment Unsuccessful',
                            'payment_not_enough': 'Payment Not Enough',
                            'fish_not_qualified': 'Fish Not Qualified'
                        },
                        inputPlaceholder: 'Select a reason',
                        showCancelButton: true,
                        confirmButtonText: 'Submit',
                        cancelButtonText: 'Cancel',
                        preConfirm: (value) => {
                            if (!value) {
                                Swal.showValidationMessage('You need to select a reason');
                            }
                            return value;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Update the status in the database
                            $.ajax({
                                url: 'update_registration.php', // Your PHP file to handle the update
                                type: 'POST',
                                data: {
                                    registration_id: registrationId,
                                    status: 'Denied', // Set status to Denied
                                    denial_reason: result.value // Include the selected reason
                                },
                                success: function(response) {
                                    Swal.fire({
                                        title: 'Status Updated!',
                                        text: 'The status has been successfully updated to Denied.',
                                        icon: 'success'
                                    });
                                },
                                error: function() {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Failed to update the status. Please try again.',
                                        icon: 'error'
                                    });
                                }
                            });
                        } else {
                            // Reset the status selection if canceled
                            $('.status-select[data-id="' + registrationId + '"]').val('Pending'); // or any default value
                        }
                    });
                } else if (newStatus === 'Accepted') {
                    // Update the status in the database for Accepted
                    $.ajax({
                        url: 'update_registration.php', // Your PHP file to handle the update
                        type: 'POST',
                        data: {
                            registration_id: registrationId,
                            status: 'Accepted' // Set status to Accepted
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Status Updated!',
                                text: 'The status has been successfully updated to Accepted.',
                                icon: 'success'
                            });
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to update the status. Please try again.',
                                icon: 'error'
                            });
                        }
                    });
                } else {
                    // Handle other statuses if needed
                }
            });
            $(document).ready(function() {
                $('#addTankForm').on('submit', function(e) {
                    e.preventDefault(); // Prevent the form from submitting normally

                    $.ajax({
                        type: 'POST',
                        url: 'add_tanks.php', // Current page URL
                        data: $(this).serialize(),
                        dataType: 'json',
                        success: function(response) {
                            // Show success or error message
                            $('#message').removeClass('alert-success alert-danger'); // Reset classes
                            $('#message').addClass(response.status === 'success' ? 'alert-success' : 'alert-danger');
                            $('#message').text(response.message).show(); // Display the message
                        },
                        error: function() {
                            $('#message').removeClass('alert-success').addClass('alert-danger');
                            $('#message').text('An error occurred while processing your request.').show();
                        }
                    });
                });
            });

            // When an image is clicked, set the modal image source
            $('.event-image').on('click', function() {
                var imgSrc = $(this).data('img');
                $('#modalImage').attr('src', imgSrc);
            });
        });
    </script>

    <!-- Modal for displaying images -->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="Image Preview" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

</body>

</html>