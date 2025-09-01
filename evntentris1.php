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
                        SELECT r.*, u.phone_number, r.payment AS payment_image 
                        FROM registration r 
                        JOIN users u ON r.user_id = u.user_id 
                        WHERE r.showcase_id = ?
                    ");
                    $registrations_stmt->bind_param("i", $showcase_id);
                    $registrations_stmt->execute();
                    $registrations_result = $registrations_stmt->get_result();

                    if ($registrations_result->num_rows > 0) {
                        echo "<table id='entriesTable'>";
                        echo "<thead><tr><th>Name</th><th>Phone Number</th><th>Category</th><th>Tanks</th><th>Pictures</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>";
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
                            echo "<td>" . $registration_row['name'] . "</td>";
                            echo "<td>" . $registration_row['phone_number'] . "</td>";
                            echo "<td>" . $category . "</td>";  // Added category column
                            echo "<td class='tank-cell'>" . $registration_row['tanks'] . "</td>";

                            echo '<td>';
                            if (!empty($registration_row['pictures'])) {
                                $pictures = json_decode($registration_row['pictures'], true);
                                foreach ($pictures as $picture) {
                                    echo '<img src="uploads/' . $picture . '" class="event-image" alt="User Uploaded Picture">';
                                }
                            } else {
                                echo 'No pictures uploaded';
                            }
                            echo '</td>';

                            echo '<td><img src="payment/' . $registration_row['payment'] . '" class="event-image" alt="Payment Image"></td>';

                            $status = $registration_row['status'];
                            echo "<td class='status-cell'>";
                            echo "<select name='status' class='status-select' data-id='" . $registration_id . "' " . ($status == "Accepted" ? "disabled" : "") . ">";
                            echo "<option value='Pending'" . ($status == "Pending" ? " selected" : "") . ">Pending</option>";
                            echo "<option value='Accepted'" . ($status == "Accepted" ? " selected" : "") . ">Accepted</option>";
                            echo "<option value='Denied'" . ($status == "Denied" ? " selected" : "") . ">Denied</option>";
                            echo "</select>";
                            echo "</td>";

                            // Assuming you've fetched the existing tanks from the cat table
                            $tank_query = $conn->prepare("SELECT tank_id FROM cat WHERE registration_id = ?");
                            $tank_query->bind_param("i", $registration_id);
                            $tank_query->execute();
                            $tank_query->bind_result($existing_tank_id);
                            $existing_tanks = [];

                            while ($tank_query->fetch()) {
                                $existing_tanks[] = $existing_tank_id;
                            }
                            $tank_query->close();

                            echo "<td>
    <form method='post' action='add_tanks.php' class='add-tanks-form'>
        <input type='hidden' name='registration_id' value='" . $registration_id . "'>
        <input type='hidden' name='tank_category' value='" . $category . "'> <!-- Auto-fetched category -->
        <select name='tank_id' class='tank-select mb-1' " . ($is_existing ? "disabled" : "") . ">
            <option value=''>Select a Tank</option>";
                            // Assuming tanks are numbered 1 to 10
                            for ($i = 1; $i <= 10; $i++) {
                                // Check if the tank is in the existing tanks array
                                $disabled = in_array($i, $existing_tanks) ? "disabled" : "";
                                echo "<option value='$i' $disabled>Tank $i - " . $category . "</option>";
                            }
                            echo "  </select>
        <select name='tank_size' class='tank-size-select mb-1' " . ($is_existing ? "disabled" : "") . ">
            <option value=''>Select Size</option>
            <option value='S'>Small</option>
            <option value='M'>Medium</option>
            <option value='L'>Large</option>
        </select>
        <br>
        <button type='submit' class='btn btn-primary' " . ($is_existing ? "disabled" : "") . ">Add</button>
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

                $.ajax({
                    url: 'update_registration.php', // Your PHP file to handle the update
                    type: 'POST',
                    data: {
                        registration_id: registrationId,
                        status: newStatus
                    },
                    success: function(response) {
                        // Show a SweetAlert notification
                        Swal.fire({
                            title: 'Status Updated!',
                            text: 'The status has been successfully updated.',
                            icon: 'success'
                        });

                        // Disable the select if the new status is 'Accepted'
                        if (newStatus === 'Accepted') {
                            $('.status-select[data-id="' + registrationId + '"]').prop('disabled', true);
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to update the status. Please try again.',
                            icon: 'error'
                        });
                    }
                });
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

        });
    </script>

</body>

</html>