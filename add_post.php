    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Post</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
        <style>
            body {
                background-color: white;
                color: black;
            }

            .navbar {
                background-color: #f8f9fa;
            }

            .navbar-brand img {
                height: 50px;
                width: auto;
                margin-right: 10px;
            }

            .navbar-toggler {
                border-color: black;
            }

            .navbar-nav .nav-link {
                margin-left: 15px;
            }

            .form-section-container {
                background-color: #f8f9fa;
                padding: 30px;
                border-radius: 8px;
                max-width: 600px;
                margin: auto;
                margin-top: 50px;
            }

            .form-section-container h2 {
                margin-bottom: 20px;
                text-align: center;
            }

            .form-control {
                margin-bottom: 15px;
            }

            .form-control input[type="text"],
            .form-control textarea {
                width: 100%;
                padding: 10px;
                border: 1px solid #ced4da;
                border-radius: 5px;
                background-color: #ffffff;
                color: black;
            }

            .form-control select {
                width: 100%;
                padding: 10px;
                border: 1px solid #ced4da;
                border-radius: 5px;
                background-color: #ffffff;
                color: black;
                appearance: none;
            }

            .form-control textarea {
                resize: none;
                min-height: 150px;
            }

            .form-control label {
                display: block;
                margin-bottom: 5px;
                color: black;
            }

            .btn {
                background-color: #ff4d4d;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 5px;
                cursor: pointer;
                display: block;
                margin: 0 auto;
            }

            .btn:hover {
                background-color: #e60000;
            }

            .alert_message {
                color: green;
                text-align: center;
                margin-top: 20px;
            }

            .alert_message.error {
                color: red;
            }
        </style>
    </head>

    <body>

        <section class="form-section">
            <div class="container form-section-container">
            <a href="user_events.php" class="btn btn-primary" style="width: 60px; margin-left:1px;">
                <i class="fa-solid fa-arrow-left"></i></a>
                <h2>Add Post</h2>

                <?php
                session_start();
                include 'conn.php';

                // Check if user is not logged in
                if (!isset($_SESSION['user_id'])) {
                    // Redirect to login page
                    header("Location: user_login.php");
                    exit();
                }

                // Retrieve user_id from session
                $user_id = $_SESSION['user_id'];

                // Fetch user's name from the users table
                $user_sql = "SELECT name FROM users WHERE user_id = ?";
                $stmt = $conn->prepare($user_sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if the query executed successfully
                if ($result->num_rows > 0) {
                    $user_row = $result->fetch_assoc();
                    $name = $user_row["name"];
                } else {
                    echo '<div class="alert_message error">Error: User not found</div>';
                }


                // Check if the form is submitted
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $title = $_POST['title'];
                    $category_id = $_POST['category_id'];
                    $body = $_POST['body'];
                    $is_featured = isset($_POST['is_featured']) ? 1 : 0;




                    // File upload
                    $target_dir = "image/";
                    $target_file = $target_dir . basename($_FILES["thumbnail"]["name"]);
                    $uploadOk = 1;
                    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                    // Check if image file is an actual image or fake image
                    if (isset($_POST["submit"])) {
                        $check = getimagesize($_FILES["thumbnail"]["tmp_name"]);
                        if ($check !== false) {
                            $uploadOk = 1;
                        } else {
                            echo "File is not an image.";
                            $uploadOk = 0;
                        }
                    }

                    // Check file size
                    if ($_FILES["thumbnail"]["size"] > 500000) {
                        echo "Sorry, your file is too large.";
                        $uploadOk = 0;
                    }

                    // Allow certain file formats
                    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                        $uploadOk = 0;
                    }

                    // Check if $uploadOk is set to 0 by an error
                    if ($uploadOk == 0) {
                        echo "Sorry, your file was not uploaded.";
                        // if everything is ok, try to upload file
                    } else {
                        if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
                            echo "The file " . htmlspecialchars(basename($_FILES["thumbnail"]["name"])) . " has been uploaded.";
                        } else {
                            echo "Sorry, there was an error uploading your file.";
                        }
                    }

                    // Insert data into the database if file upload was successful
if ($uploadOk == 1) {
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO post (title, body, thumbnail, category_id, is_featured, name, confirmed) VALUES (?, ?, ?, ?, ?, ?, 0)");
    $stmt->bind_param("sssiis", $title, $body, $target_file, $category_id, $is_featured, $name);

    // Execute the statement
    if ($stmt->execute()) {
        echo '<div class="alert_message">Post added successfully. It will appear after admin confirmation.</div>';
    } else {
        echo '<div class="alert_message error">Error: ' . $stmt->error . '</div>';
    }

    // Close the statement
    $stmt->close();
}

                }



                // Fetch categories from the database for the dropdown
                $category_sql = "SELECT * FROM categories";
                $category_result = mysqli_query($conn, $category_sql);

                // Close connection
                $conn->close();
                ?>

                <form action="" method="POST" enctype="multipart/form-data" class="form-control">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" placeholder="Enter title">

                    <label for="category">Category</label>
                    <select id="category" name="category_id">
                        <?php
                        if (mysqli_num_rows($category_result) > 0) {
                            while ($row = mysqli_fetch_assoc($category_result)) {
                                echo '<option value="' . $row["id"] . '">' . $row["title"] . '</option>';
                            }
                        }
                        ?>
                    </select>

                    <label for="body">Body</label>
                    <textarea id="body" name="body" rows="5" placeholder="Enter body"></textarea>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                        <label class="form-check-label" for="is_featured">Featured</label>
                    </div>

                    <div class="form-control">
                        <label for="thumbnail">Add Thumbnail</label>
                        <input type="file" id="thumbnail" name="thumbnail">
                    </div>

                    <button type="submit" class="btn">Add Post</button>
                </form>
            </div>
        </section>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-BHT8Aw8FnzvxI7LRAdJ6sDlJy2RFrx+aT0zPzG3pL85Dkkpr0h3Rc6A9k8JNcYBC" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-KqVRcr9xqBI9nIkH2lssay4Wf8WR0kUirGK2VpBrUV7NkZ/80/twAg3rU7oZhYVT" crossorigin="anonymous"></script>
    </body>

    </html>