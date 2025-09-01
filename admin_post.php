<?php
// Include the database connection file
session_start();
include 'conn.php';

// Check if the form is submitted to confirm or decline a post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['confirm_post'])) {
        $post_id = $_POST['post_id'];
        // Update the confirmed column of the post
        $confirm_sql = "UPDATE post SET confirmed = 1 WHERE id = ?";
        $stmt = $conn->prepare($confirm_sql);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['decline_post'])) {
        $post_id = $_POST['post_id'];
        // Optionally, delete the declined post from the database
        $decline_sql = "DELETE FROM post WHERE id = ?";
        $stmt = $conn->prepare($decline_sql);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch unconfirmed posts from the post table
$sql = "SELECT * FROM post WHERE confirmed = 0";
$result = $conn->query($sql);

// Function to truncate text
function truncate_text($text, $max_length = 100) {
    if (strlen($text) > $max_length) {
        return substr($text, 0, $max_length) . '...';
    } else {
        return $text;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - All Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .post-image-container {
            max-width: 150px;
            max-height: 150px;
            overflow: hidden;
            margin-right: 20px;
        }

        .post-image {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .card-text {
            max-height: 4.5em; /* Adjust based on your preference */
            overflow: hidden;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <?php include 'navbar.php'; ?>
            <div class="container">
                <h1 class="text-center my-4">Admin - All Posts</h1>
                <div class="row">
                    <?php
                    // Check if there are unconfirmed posts in the result set
                    if ($result->num_rows > 0) {
                        // Loop through each unconfirmed post
                        while ($row = $result->fetch_assoc()) {
                            // Display post details and confirmation/decline buttons
                            echo '<div class="col-md-6">';
                            echo '<div class="card mb-4">';
                            echo '<div class="d-flex align-items-start">';
                            echo '<div class="post-image-container">';
                            echo '<img src="' . htmlspecialchars($row["thumbnail"]) . '" class="post-image" alt="' . htmlspecialchars($row["title"]) . '">';
                            echo '</div>'; // Close post-image-container
                            echo '<div class="flex-grow-1">';
                            echo '<div class="card-body">';
                            echo '<h5 class="card-title">' . htmlspecialchars($row["title"]) . '</h5>';
                            echo '<p class="card-text">' . htmlspecialchars(truncate_text($row["body"], 100)) . '</p>';
                            echo '<div class="d-flex justify-content-end">';
                            echo '<form action="" method="POST" class="me-2">';
                            echo '<input type="hidden" name="post_id" value="' . $row["id"] . '">';
                            echo '<button type="submit" name="confirm_post" class="btn btn-primary me-2">Confirm Post</button>';
                            echo '<button type="submit" name="decline_post" class="btn btn-danger">Decline Post</button>';
                            echo '</form>';
                            echo '</div>'; // Close justify-content-end
                            echo '</div>'; // Close card-body
                            echo '</div>'; // Close flex-grow-1
                            echo '</div>'; // Close flex container
                            echo '</div>'; // Close card
                            echo '</div>'; // Close col-md-6
                        }
                    } else {
                        echo '<div class="col">';
                        echo '<div class="alert alert-warning" role="alert">No unconfirmed posts found.</div>';
                        echo '</div>'; // Close col
                    }

                    // Close the database connection
                    $conn->close();
                    ?>
                </div> <!-- Close row -->
            </div> <!-- Close container -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-BHT8Aw8FnzvxI7LRAdJ6sDlJy2RFrx+aT0zPzG3pL85Dkkpr0h3Rc6A9k8JNcYBC" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-KqVRcr9xqBI9nIkH2lssay4Wf8WR0kUirGK2VpBrUV7NkZ/80/twAg3rU7oZhYVT" crossorigin="anonymous"></script>
</body>

</html>
