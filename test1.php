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

// Fetch event information from the database along with the count of associated registrations
$result = $conn->query("SELECT showcase.showcase_id AS showcase_id, showcase.title, showcase.date, 
                        COUNT(registration.registration_id) AS num_registrations
                        FROM showcase 
                        LEFT JOIN registration ON showcase.showcase_id = registration.showcase_id
                        GROUP BY showcase.showcase_id");

// Check for query execution success
if (!$result) {
    die("Error: " . $conn->error);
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

    <title>Events</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
            padding: 0;
        }

        .form {
            margin-left: 60px;
            width: 120%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        tr[data-href] {
            cursor: pointer;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var rows = document.querySelectorAll("tr[data-href]");
            rows.forEach(function(row) {
                row.addEventListener("click", function() {
                    window.location.href = row.getAttribute("data-href");
                });
            });
        });
    </script>
</head>

<body style="background-color: #eefafd;">
    <?php include 'sidebar.html'; ?>

    <div id="content-wrapper" class=" d-sm-flex flex-column" style="background-color: #eefafd;">
        <div id="content">
            <?php include 'navbar.php'; ?>

            <section>
                <center>
                    <h2>Manage Events</h2>
                </center>

                <form method="POST" action="showcase.php" class="form">
                    <div class="container-fluid">

                        <?php if (!empty($successMsg)) : ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $successMsg; ?>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-lg-9">
                                <div class="card shadow mb-4">
                                    <div class="card-body">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr style="color:black;">
                                                    <th scope="col">Event Title</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Entries</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $statusBadgeClass = '';
                                                        $status = '';

                                                        $today = date('Y-m-d');

                                                        if ($row['date'] < $today) {
                                                            $statusBadgeClass = 'bg-danger';
                                                            $status = 'Closed';
                                                        } elseif ($row['date'] == $today) {
                                                            $statusBadgeClass = 'bg-success';
                                                            $status = 'Open';
                                                        } elseif (strtotime($row['date']) <= strtotime('+1 week')) {
                                                            $statusBadgeClass = 'bg-warning';
                                                            $status = 'Soon';
                                                        } else {
                                                            $statusBadgeClass = 'bg-success';
                                                            $status = 'Open';
                                                        }
                                                ?>
                                                        <tr style="color:black;" data-href="event_entries.php?showcase_id=<?= $row['showcase_id'] ?>">
                                                            <td scope="row"><?php echo $row['title']; ?></td>
                                                            <td scope="row"><?php echo $row['date']; ?></td>
                                                            <td style="color:white;"><span class="badge <?= $statusBadgeClass ?>"><?= $status ?></span></td>
                                                            <td>
                                                                <?php
                                                                if (isset($row['num_registrations']) && $row['num_registrations'] > 0) {
                                                                    echo $row['num_registrations'] . ' entr' . ($row['num_registrations'] !== 1 ? "ies" : "y");
                                                                } else {
                                                                    echo "0 entries";
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <form method="POST" action="delete_event.php">
                                                                    <input type="hidden" name="showcase_id" value="<?php echo $row['showcase_id']; ?>">
                                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="6">No Events found.</td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <a class="btn btn-secondary" href="event.php" role="button">Add Event</a>
                            </div>
                        </div>

                        <?php if (!empty($errorMsg)) : ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $errorMsg; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </form>
            </section>
        </div>

        <?php include 'footer.php'; ?>
    </div>
</body>

</html>
