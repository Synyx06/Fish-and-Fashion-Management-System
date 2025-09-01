<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}
?>    
    
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <link href="log.png" rel="icon">
        <link href="log.png" rel="apple-touch-icon">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Create Event</title>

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

            h2 {
                color: #333;
            }

            p {
                color: white;
            }

            #appointment-form {
                max-width: 1400px;
                margin: auto;
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            #k1 {
                display: block;
                margin-bottom: 8px;
            }

            #title,
            #date,
            #description,
            #address,
            #entry_fee,
            #image,
            #category {
                width: 100%;
                padding: 10px;
                margin-bottom: 16px;
                border: 1px solid #ccc;
                border-radius: 4px;
                box-sizing: border-box;
            }

            button {
                background-color: #333;
                color: #fff;
                padding: 10px 20px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }

            button:hover {
                background-color: #555;
            }
        </style>
    </head>

    <body>
         <?php include 'sidebar.html'; ?>
            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">
                    <?php include 'navbar.php'; ?>
                <section>
                    <center>
                        <h2>Create Event</h2>
                    </center>
                    <div id="appointment-form">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                            <!-- Begin Page Content -->
                            <div class="container-fluid">
                                <a href="showcase.php" class="btn btn-primary">
                                    <i class="fa-solid fa-arrow-left"></i></a>
                                <div class="col-md-14 mt-3">
                                    <label>Event Title</label>
                                    <input type="text" id="title" name="title" placeholder="Enter event title" required>
                                </div>
                                <div class="col-md-14 mt-3">
                                    <label>Date of Event</label>
                                    <input type="date" id="date" name="date" required>
                                </div>
                                <div class="col-md-14 mt-3">
                                    <label>Address</label>
                                    <input type="text" id="address" name="address" placeholder="Enter event address" required>
                                </div>
                                <div class="col-md-14 mt-3">
                                    <label>Entry Fee</label>
                                    <input type="number" id="entry_fee" name="entry_fee" placeholder="Enter entry fee">
                                </div>
                                <div class="col-md-14 mt-3">
                                    <label>Category</label>
                                    <select id="category" name="category" required>
                                        <option value="">Select a category</option>
                                        <option value="Guppy">Guppy and Flowerhorn</option>
                                    </select>
                                </div>
                                <div class="col-md-14 mt-3">
                                    <label>Description</label>
                                    <textarea id="description" name="description" placeholder="Enter event description" rows="4" cols="50" required></textarea>
                                </div>
                                <div class="col-md-14 mt-3">
                                    <label>Upload Image</label>
                                    <input type="file" id="image" name="image" accept="image/*">
                                </div>
                                <div class="row-md-6 mt-4">
                                    <?php
                                    if (isset($_POST['submit'])) {
                                        // Database connection
                                        include 'conn.php';

                                        // Handle image upload
                                        $targetDirectory = "uploads/";
                                        $targetFile = $targetDirectory . basename($_FILES["image"]["name"]);
                                        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

                                        $uploadOk = 1;

                                        // Check if image file is a actual image or fake image
                                        $check = getimagesize($_FILES["image"]["tmp_name"]);
                                        if ($check !== false) {
                                            // Allow certain file formats
                                            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                                                echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                                                $uploadOk = 0;
                                            }
                                        } else {
                                            echo "File is not an image.";
                                            $uploadOk = 0;
                                        }

                                        // Check if $uploadOk is set to 0 by an error
                                        if ($uploadOk == 0) {
                                            echo "<script>swal('Error!', 'Sorry, your file was not uploaded.', 'error');</script>";
                                        } else {
                                            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                                                echo "<script>swal('Success!', 'The file " . htmlspecialchars(basename($_FILES["image"]["name"])) . " has been uploaded.', 'success');</script>";

                                                // Prepare other fields
                                                $title = $_POST['title'];
                                                $date = $_POST['date'];
                                                $description = $_POST['description'];
                                                $address = $_POST['address'];
                                                $entry_fee = $_POST['entry_fee'];
                                                $category = $_POST['category']; // Added category field

                                                // SQL to insert event into the database
                                                $sql = "INSERT INTO showcase (title, date, description, image, address, entry_fee, category) VALUES (?,?,?,?,?,?,?)"; // Modified query to include category
                                                $stmt = $conn->prepare($sql);
                                                $stmt->bind_param("sssssss", $title, $date, $description, $targetFile, $address, $entry_fee, $category); // Adjusted bind_param accordingly

                                                if ($stmt->execute()) {
                                                    echo "<script>swal('Success!', 'Event posted successfully', 'success');</script>";
                                                } else {
                                                    echo "<script>swal('Error!', 'Failed to post event: " . $stmt->error . "', 'error');</script>";
                                                }

                                                $stmt->close();
                                            } else {
                                                echo "<script>swal('Error!', 'Sorry, there was an error uploading your file.', 'error');</script>";
                                            }
                                        }

                                        $conn->close();
                                    }
                                    ?>

                                    <input type="submit" value="Create Event" class="btn btn-primary text-white shadow mb-1 rounded" name="submit">
                                    <input type="button" value="Cancel" class="btn btn-danger text-white shadow mb-1 rounded" onclick="window.location.href='category.php'">
                                </div>
                            </div>
                            <!-- /.container-fluid -->
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </body>

    </html>