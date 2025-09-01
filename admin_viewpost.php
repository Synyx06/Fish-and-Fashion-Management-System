<?php
include 'conn.php';

// Check if post ID is provided in the URL
if(isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $post_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch post details from the database based on the provided ID
    $sql = "SELECT post.*, post.name AS author_name, categories.title AS category_title 
            FROM post 
            LEFT JOIN categories ON post.category_id = categories.id
            WHERE post.id = $post_id AND post.confirmed = 1";

    $result = $conn->query($sql);

    if ($result) {
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            // Display post details
            echo '<!DOCTYPE html>
                  <html lang="en">
                  <head>
                      <meta charset="UTF-8">
                      <meta name="viewport" content="width=device-width, initial-scale=1.0">
                      <title>' . htmlspecialchars($row["title"]) . '</title>
                      <link rel="stylesheet" href="styles.css"> <!-- Include your CSS file -->
                  </head>
                  <body>';
            
            // Include your navigation bar or header here if needed
            
            echo '<div class="container">

            <a href="admin_index.php" class="btn btn-primary mb-2">
                <i class="fa-solid fa-arrow-left"></i></a>

                      <div class="post">
                          <div class="post-header">
                              <h1>' . htmlspecialchars($row["title"]) . '</h1>
                              <p class="post-meta">Author: ' . htmlspecialchars($row["author_name"]) . ' | Category: ' . htmlspecialchars($row["category_title"]) . '</p>
                          </div>
                          <div class="post-content">
                              <img src="' . htmlspecialchars($row["thumbnail"]) . '" alt="' . htmlspecialchars($row["title"]) . '" class="post-image">
                              <p>' . htmlspecialchars($row["body"]) . '</p>
                          </div>
                      </div>
                  </div>';

            // Include your footer or any closing HTML elements here
            
            echo '</body>
                  </html>';
        } else {
            // If no post found with the provided ID, display an error message or redirect to an error page
            echo "Post not found.";
        }
    } else {
        // If there's an error in the query, display an error message or redirect to an error page
        echo "Error: " . $conn->error;
    }
} else {
    // If no post ID provided in the URL, display an error message or redirect to an error page
    echo "Post ID not provided.";
}

$conn->close();
?>


<!DOCTYPE html>
<html>
    <body>
        <head>
        <meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    color: #333;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.post {
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-bottom: 20px;
}

.post-header h1 {
    font-size: 2em;
    margin-bottom: 10px;
}

.post-meta {
    font-size: 0.8em;
    color: #777;
}

.post-content p {
    line-height: 1.6;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

</style>
        </head>

    </body>
</html>