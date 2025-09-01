<?php
session_start();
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

    <title>All Posts</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            background-color: white;
            color: black;
            font-family: Arial, sans-serif;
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



        .post-container {
            max-width: 1200px;
            margin: auto;
            margin-top: 10px;
        }

        .post {
            position: relative;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none; /* Ensure links have no underline */
            color: black; /* Ensure the text color is black */
            transition: transform 0.3s; /* Add transition for smooth hover effect */
        }

        .post:hover {
            transform: scale(1.05); /* Scale up the post slightly on hover */
            text-decoration: none;
            color: black;
        }

        .post img {
            max-width: 100%;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .post h2 {
            margin-bottom: 10px;
        }

        .post p {
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 3; /* Number of lines to show */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .post .category {
            background-color: #f8f9fa;
            color: #495057;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .post .featured {
            color: #ff4d4d;
            font-weight: bold;
        }

        .post_info {
            color: black;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
            width: 100%;
        }

        .post_title a {
            color: black;
            text-decoration: none;
        }

        .post_title a:hover {
            text-decoration: underline;
        }

        .category_button {
            background: rgb(46, 46, 56);
            color: rgb(166, 166, 166);
            display: inline-block;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            text-align: center;
        }

        .category_button:hover {
            color: white;
        }
    </style>
</head>

<body>

    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'user_navbar.php'; ?>


            </header>

            <section class="post-container">
                <div class="container">
                    <h1 class="text-center mb-5">All Posts</h1>
                    <div class="row">
                        <?php
                        include 'conn.php';

                        function truncate_text($text, $max_chars) {
                            if (strlen($text) > $max_chars) {
                                $text = substr($text, 0, $max_chars) . '...';
                            }
                            return $text;
                        }

                        $sql = "SELECT post.*, post.name AS author_name, categories.title AS category_title 
                        FROM post 
                        LEFT JOIN categories ON post.category_id = categories.id
                        WHERE post.confirmed = 1";

                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<div class="col-md-4 mb-4">';
                                echo '<a href="post.php?id=' . htmlspecialchars($row["id"]) . '" class="post-link" style="text-decoration: none">';
                                echo '<div class="post">';
                                echo '<div class="post_info"></div>';
                                echo '<img src="' . htmlspecialchars($row["thumbnail"]) . '" alt="' . htmlspecialchars($row["title"]) . '">';
                                echo '<h2 class="post_title">' . htmlspecialchars($row["title"]) . '</h2>';
                                echo '<p class="post_body">' . htmlspecialchars(truncate_text($row["body"], 150)) . '</p>'; // Adjust max_chars as needed
                                echo '<span class="category_label"><strong>Category:</strong> ' . htmlspecialchars($row["category_title"]) . '</span>';
                                echo '<div class="post_author">';
                                echo '<div class="post_author-avatar mt-3 mb-3">';
                                $name = htmlspecialchars($row["author_name"]);
                                echo "Author: $name<br>";
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                                echo '</a>';
                                echo '</div>';
                            }
                        } else {
                            echo "0 results";
                        }
                        $conn->close();
                        ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-BHT8Aw8FnzvxI7LRAdJ6sDlJy2RFrx+aT0zPzG3pL85Dkkpr0h3Rc6A9k8JNcYBC" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-KqVRcr9xqBI9nIkH2lssay4Wf8WR0kUirGK2VpBrUV7NkZ/80/twAg3rU7oZhYVT" crossorigin="anonymous"></script>
</body>

</html>
