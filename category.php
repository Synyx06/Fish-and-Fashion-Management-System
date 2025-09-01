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

// Fetch data from the cat table along with related information from registration and tanks, ordered by tank_id
$stmt = $conn->prepare("
    SELECT 
        c.registration_id, 
        r.name, 
        c.tank_id, 
        c.tank_size, 
        c.tank_category,
        c.phone_number,
        t.capacity 
    FROM cat c 
    JOIN registration r ON c.registration_id = r.registration_id 
    JOIN tanks t ON c.tank_id = t.tank_number
    ORDER BY CAST(c.tank_id AS UNSIGNED) ASC
");
$stmt->execute();
$result = $stmt->get_result();

// Organize data by category and size
$data = [];
while ($row = $result->fetch_assoc()) {
    $category = $row['tank_category'];
    $size = $row['tank_size'];
    $data[$category][$size][] = $row;
}

// Define the possible sizes
$sizes = ['S', 'M', 'L'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Category Table</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        .category-header {
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .tank-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .tank-box {
            border: 2px solid #000;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .occupied {
            background-color: #d9534f;
            color: #fff;
            cursor: not-allowed;
        }

        .tank-box-name {
            margin-top: 10px;
            font-size: 14px;
            font-weight: normal;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-sm-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>
            <h2 class="text-center">Fish Categories</h2>
            <div class="container">

                <?php
                foreach ($data as $category => $categorySizes) {
                    echo "<div class='category-header'>" . htmlspecialchars($category) . "</div>";
                    echo "<div class='tank-grid'>";

                    // Iterate over predefined sizes
                    foreach ($sizes as $size) {
                        // Check if there is data for this category and size
                        if (!empty($categorySizes[$size])) {
                            foreach ($categorySizes[$size] as $row) {
                                $modalId = "modal" . htmlspecialchars($row['tank_id']) . htmlspecialchars($row['tank_size']);

                                echo "<div class='tank-box' data-toggle='modal' data-target='#$modalId'>
                                        tank no " . htmlspecialchars($row['tank_id']) . " - " . htmlspecialchars($row['tank_size']) . "
                                        <div class='tank-box-name'>" . htmlspecialchars($row['name']) . "</div>
                                      </div>";

                                // Modal for each tank
                                echo "<div class='modal fade' id='$modalId' tabindex='-1' role='dialog' aria-labelledby='modalLabel' aria-hidden='true'>
                                        <div class='modal-dialog modal-lg modal-dialog-centered' role='document'>
                                            <div class='modal-content'>
                                                <div class='modal-header'>
                                                    <h5 class='modal-title'>" . htmlspecialchars($category) . " - " . htmlspecialchars($size) . " Size Details</h5>
                                                    <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                                                        <span aria-hidden='true'>&times;</span>
                                                    </button>
                                                </div>
                                                <div class='modal-body'>
                                                    <table class='table table-striped'>
                                                        <thead>
                                                            <tr>
                                                                <th>Registration ID</th>
                                                                <th>Name</th>
                                                                <th>Tank ID</th>
                                                                <th>Tank Size</th>
                                                                <th>Tank Category</th>
                                                                <th>Phone Number</th>  <!-- Display phone number -->
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>" . htmlspecialchars($row['registration_id']) . "</td>
                                                                <td>" . htmlspecialchars($row['name']) . "</td>
                                                                <td>" . htmlspecialchars($row['tank_id']) . "</td>
                                                                <td>" . htmlspecialchars($row['tank_size']) . "</td>
                                                                <td>" . htmlspecialchars($row['tank_category']) . "</td>
                                                                <td>" . htmlspecialchars($row['phone_number']) . "</td> <!-- Display phone number here -->
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>";
                            }
                        } else {
                            echo "<div class='tank-box'>Empty Tank</div>";
                        }
                    }

                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

</body>

</html>

<?php
$conn->close();
?>