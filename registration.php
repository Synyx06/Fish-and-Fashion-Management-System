<?php
// Database connection
include 'conn.php';

// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "User is not logged in.";
    exit;
}

$email = $_SESSION['user_id']; // Fetch the email from the session

// Fetch the user_id from the users table
$sql_user = "SELECT user_id FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
if (!$stmt_user) {
    die("Error preparing statement: " . $conn->error);
}
$stmt_user->bind_param("s", $email);
if (!$stmt_user->execute()) {
    die("Error executing statement: " . $stmt_user->error);
}
$stmt_user->bind_result($user_id);
if (!$stmt_user->fetch()) {
    die("Error fetching result: " . $stmt_user->error);
}
$stmt_user->close();

// Fetch the event title from the database
$title = "";
if (isset($_GET['showcase_id'])) {
    $showcase_id = $_GET['showcase_id'];
    $sql_event = "SELECT title FROM showcase WHERE showcase_id = ?";
    $stmt_event = $conn->prepare($sql_event);
    if (!$stmt_event) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt_event->bind_param("i", $showcase_id);
    if (!$stmt_event->execute()) {
        die("Error executing statement: " . $stmt_event->error);
    }
    $stmt_event->bind_result($title);
    if (!$stmt_event->fetch()) {
        die("Error fetching result: " . $stmt_event->error);
    }
    $stmt_event->close();
} else {
    $title = "Unknown Showcase"; // Default title if showcase ID is not set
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

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <title>Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #555;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="user_events.php" class="btn btn-primary">
            <i class="fa-solid fa-arrow-left"></i></a>
        <h2>Registration Form for <br><strong><?php echo $title; ?></strong></h2>
        <form action="registration_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="showcase_id" value="<?php echo $showcase_id; ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>"> <!-- Include user_id in form -->
            <!-- Remove the name input field -->
            <!-- <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" readonly required>
            </div> -->
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option value="Guppy">Guppy</option>
                    <option value="Flowerhorn">Flowerhorn</option>
                </select>
            </div>
            <div class="form-group" id="pictures-container">
                <label for="pictures">Picture of fish:</label>
                <input type="file" id="pictures" name="pictures[]" class="form-control-file" multiple>
            </div>

            <div class="mb-3 add">
                <strong>
                    <h3 style="color: #333;">G Cash Info</h3>
                </strong>
                <p>Name: Fins And Fashion</p>
                <p>Number: 09123456789</p>
            </div>
            <!-- Button to trigger the SweetAlert -->
            <button id="alertButton" class="btn btn-secondary">Scan Gcash</button>

            <!-- SweetAlert2 JavaScript -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                // Add event listener to the button
                document.getElementById('alertButton').addEventListener('click', function() {
                    // Show SweetAlert when button is clicked
                    Swal.fire({
                        title: "Please Upload proof of payment below",
                        text: "Gcash Info ",
                        imageUrl: "gcashsample.jpg",
                        imageWidth: 300,
                        imageHeight: 400,
                        imageAlt: "Gcash"
                    });
                });
            </script>

            <div class="form-group mt-4">
                <label for="payment">Proof of Payment:</label>
                <input type="file" id="payment" name="payment" class="form-control-file" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('tanks').addEventListener('input', function() {
            var numberOfTanks = this.value;
            var container = document.getElementById('pictures-container');
            container.innerHTML = '<label for="pictures">Pictures (if more than 1 tank):</label>';

            if (numberOfTanks > 1) {
                for (var i = 0; i < numberOfTanks; i++) {
                    var input = document.createElement('input');
                    input.type = 'file';
                    input.name = 'pictures[]';
                    input.className = 'form-control-file';
                    container.appendChild(input);
                }
            } else {
                var input = document.createElement('input');
                input.type = 'file';
                input.name = 'pictures[]';
                input.className = 'form-control-file';
                container.appendChild(input);
            }
        });
    </script>
</body>

</html>

<?php
// Close database connection
$conn->close();
?>