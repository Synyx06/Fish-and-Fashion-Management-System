<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background-color: black;
            color: white;
        }

        .navbar {
            background-color: #2e2e38;
        }

        .navbar-brand img {
            height: 50px;
            width: auto;
            margin-right: 10px;
        }

        .navbar-toggler {
            border-color: white;
        }

        .navbar-nav .nav-link {
            margin-left: 15px;
        }

        .post-container {
            background-color: #2e2e38;
            padding: 30px;
            border-radius: 8px;
            max-width: 800px;
            margin: auto;
            margin-top: 50px;
        }

        .post {
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #444;
        }

        .post-title {
            font-size: 24px;
            font-weight: bold;
            color: #ff4d4d;
            margin-bottom: 10px;
        }

        .post-body {
            color: #ccc;
            margin-bottom: 20px;
        }

        .post-thumbnail {
            margin-bottom: 20px;
        }

        .post-actions {
            margin-top: 10px;
        }

        .post-action {
            margin-right: 10px;
            color: #ff4d4d;
            cursor: pointer;
        }

        .post-action:hover {
            color: #e60000;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="image/logo.png" alt="Logo">
                Your Website
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Contact Us</a>
                    </li>
                </ul>
                <span>
                    <i class="fa-solid fa-cart-shopping text-white"></i>
                    |
                    <i class="fa-solid fa-user text-white"></i>
                    Hello |
                    <i class="fa-solid fa-right-from-bracket text-white"></i>
                    <a href="#" class="text-white">Logout</a>
                </span>
            </div>
        </div>
    </nav>
    <section class="post-container">
        <div class="table-responsive">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Database configuration
                    include 'conn.php';

                    // Fetch posts from the database
                    $sql = "SELECT * FROM post";
                    $result = mysqli_query($con, $sql);

                    // Display posts
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>
                                <td>' . $row["title"] . '</td>
                                <td>
                                    <a href="edit_post.php?id=' . $row["id"] . '" class="post-action"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="#" class="post-action delete-post" data-post-id="' . $row["id"] . '"><i class="fas fa-trash-alt"></i> Delete</a>

                                </td>
                              </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='2' class='text-center'>No posts found</td></tr>";
                    }

                    // Close connection
                    mysqli_close($con);
                    ?>
                </tbody>
            </table>
        </div>
    </section>
    <script>
        $(document).ready(function() {
            // Event listener for delete buttons
            $('.delete-post').on('click', function(e) {
                e.preventDefault();
                // Get post ID from data attribute
                var postId = $(this).data('post-id');
                // Confirm deletion
                if (confirm("Are you sure you want to delete this post?")) {
                    // Send AJAX request to delete post
                    $.ajax({
                        type: 'POST',
                        url: 'delete_post.php', // Specify URL to delete_post.php or your delete endpoint
                        data: {
                            id: postId
                        }, // Pass post ID as data
                        success: function(response) {
                            // Refresh page or update UI as needed
                            location.reload(); // Reload the page after successful deletion
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            // Handle error
                            alert('Error deleting post. Please try again.');
                        }
                    });
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-BHT8Aw8FnzvxI7LRAdJ6sDlJy2RFrx+aT0zPzG3pL85Dkkpr0h3Rc6A9k8JNcYBC" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-KqVRcr9xqBI9nIkH2lssay4Wf8WR0kUirGK2VpBrUV7NkZ/80/twAg3rU7oZhYVT" crossorigin="anonymous"></script>
</body>

</html>