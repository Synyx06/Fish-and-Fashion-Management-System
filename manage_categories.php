<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
    <style>
        body {
            background-color: black;
            color: white;
        }

        .dashboard {
            padding: 50px 0;
        }

        .dashboard_container {
            display: flex;
            justify-content: center;
        }

        aside {
            width: 300px;
            background-color: #2e2e38;
            border-radius: 8px;
            padding: 20px;
            margin-right: 20px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 15px;
        }

        a {
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
        }

        a:hover {
            color: #ff4d4d;
        }

        h5 {
            margin-left: 10px;
        }

        .fa {
            font-size: 1.5rem;
        }

        main {
            background-color: #2e2e38;
            padding: 20px;
            border-radius: 8px;
            flex-grow: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #444;
            text-align: left;
        }

        th {
            background-color: #444;
        }

        .btn.sm {
            padding: 5px 10px;
            background-color: #ff4d4d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn.sm:hover {
            background-color: #e60000;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark">
    <div class="container-fluid">
        <img src="image/logo.png" style="height: 50px; width: auto; margin-left: 20px;"> 
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item" style="margin-left: 480px;">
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
<section class="dashboard">
    <div class="container dashboard_container">
        <aside>
            <ul>
                <li>
                    <a href="add_post.php">
                        <i class="fa fa-pen"></i>
                        <h5>Add Post</h5>
                    </a>
                </li>
                <li>
                    <a href="add_category.php">
                        <i class="fa fa-list"></i>
                        <h5>Add Categories</h5>
                    </a>
                </li>
            </ul>
        </aside>
        <main>
            <h2>Manage Categories</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Database configuration
include 'conn.php';

                    // Fetch categories from the database
                    $sql = "SELECT * FROM categories";
                    $result = mysqli_query($con, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>
                                    <td>' . $row["title"] . '</td>
                                    <td><a href="category.php?id=' . $row["id"] . '" class="btn sm">Edit</a></td>
                                    <td><a href="delete-category.php?id=' . $row["id"] . '" class="btn sm">Delete</a></td>
                                  </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='3'>No categories found</td></tr>";
                    }

                    // Close connection
                    mysqli_close($con);
                    ?>
                </tbody>        
            </table>
        </main>
    </div>
</section>
</body>
</html>
