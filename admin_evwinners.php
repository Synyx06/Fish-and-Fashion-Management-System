<?php
session_start();
// Include database connection
include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Upload PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container { 
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-top: 0;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #666;
        }

        select,
        input[type="file"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }


    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'navbar.php'; ?>

            <div class="container" style="width: 500px;">
                <h2>Upload PDF File</h2>
                <form action="upload_winners.php" method="post" enctype="multipart/form-data">
                    <label for="showcase_info">Select Title:</label>
                    <select name="showcase_info" id="title">
                        <?php
                        // Fetch titles, dates, and showcase_id from the showcase table
                        $query = "SELECT showcase_id, title, date FROM showcase";
                        $result = $conn->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                // Store both showcase_id and title in the value, separated by a delimiter
                                echo '<option value="' . $row['showcase_id'] . '|' . $row['title'] . '">' . 
                                     $row['title'] . '</option>';
                            }
                        } else {
                            echo '<option value="">No titles found</option>';
                        }
                        ?>
                    </select>
                    <label for="pdf_file">Select PDF File:</label>
                    <input type="file" name="pdf_file" id="pdf_file" accept=".pdf">
                    <input type="submit" value="Upload">
                </form>
            </div>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>