<?php
include 'conn.php';
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];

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
    <title>Products</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Include SweetAlert CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    :root {
        --primary-color: #4e73df;
        --secondary-color: #858796;
        --success-color: #1cc88a;
        --background-color: #f8f9fc;
        --sidebar-width: 250px;
    }

    body {
        font-family: 'Nunito', sans-serif;
        background-color: var(--background-color);
        color: #444;
    }

    .container-fluid {
        padding: 1.5rem;
    }

    .main-content {
        display: flex;
        gap: 2rem;
        padding: 1.5rem;
        max-width: 1800px;
        margin: 0 auto;
    }

    /* Filter Form Styling */
    #filterForm {
        background: white;
        padding: 1.5rem;
        border-radius: 0.5rem;
        box-shadow: 0 0.15rem 1.75rem rgba(0, 0, 0, 0.15);
        height: fit-content;
        position: sticky;
        top: 1.5rem;
        width: var(--sidebar-width);
        flex-shrink: 0;
    }

    #filterForm h3 {
        color: var(--primary-color);
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
        font-weight: 700;
    }

    #filterForm label {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 0.5rem;
        display: block;
    }

    #filterForm select,
    #filterForm input[type="text"] {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        margin-bottom: 1rem;
        transition: border-color 0.2s ease;
    }

    #filterForm select:focus,
    #filterForm input[type="text"]:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

    #filterForm .radio-group {
        margin-bottom: 1rem;
    }

    #filterForm .radio-option {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    #filterForm input[type="radio"] {
        margin-right: 0.5rem;
    }

    /* Products Grid Styling */
    .products-container {
        flex-grow: 1;
    }

    .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .product {
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 0.15rem 1.75rem rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .product:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.2);
    }

    .product img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }

    .product-info {
        padding: 1.25rem;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .product-description {
        color: var(--secondary-color);
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }

    .btn {
        padding: 0.75rem 1.25rem;
        border-radius: 0.35rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .btn-primary:hover {
        background-color: #2e59d9;
        border-color: #2e59d9;
        transform: translateY(-1px);
    }

    .btn-success {
        background-color: var(--success-color);
        border-color: var(--success-color);
    }

    .btn-success:hover {
        background-color: #169b6b;
        border-color: #169b6b;
        transform: translateY(-1px);
    }

    .page-title {
        text-align: center;
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 2rem;
        font-size: 2rem;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-content {
            flex-direction: column;
        }

        #filterForm {
            position: relative;
            width: 100%;
            top: 0;
            margin-bottom: 1.5rem;
        }

        .products {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem;
        }

        .main-content {
            padding: 1rem;
        }

        .products {
            gap: 1rem;
        }
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--secondary-color);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--primary-color);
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
            <div>
                <center>
                    <div style="margin-bottom: 20px;">
                        <h1 class="page-title">Products</h1>
                    </div>
                </center>

                <div class="container">
                    <div class="main-content">
                        <form id="filterForm" method="post">
                            <h3>Filter Products</h3>
                            <label for="search">Search:</label>
                            <input type="text" id="search" name="search">

                            <div class="radio-group">
                                <label>Price Range:</label>
                                <div class="radio-option">
                                    <input type="radio" id="price_low" name="price_range" value="low">
                                    <label for="price_low">Up to ₱300</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="price_mid" name="price_range" value="mid">
                                    <label for="price_mid">₱400 - ₱500</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="price_high" name="price_range" value="high">
                                    <label for="price_high">Over ₱1000</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="price_all" name="price_range" value="all" checked>
                                    <label for="price_all">All</label>
                                </div>
                            </div>

                            <label for="category">Category:</label>
                            <select id="category" name="category">
                                <option value="all">All</option>
                                <option value="tank">Tanks</option>
                                <option value="substrate">Substrate</option>
                                <option value="ornaments">Ornaments</option>
                            </select>
                        </form>

                        <div class="products-container">
                            <div class="products" id="products"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            function fetchProducts() {
                var search = $('#search').val();
                var priceRange = $('input[name="price_range"]:checked').val();
                var category = $('#category').val();

                var minPrice = 0;
                var maxPrice = Number.MAX_SAFE_INTEGER;

                switch (priceRange) {
                    case 'low':
                        maxPrice = 350;
                        break;
                    case 'mid':
                        minPrice = 400;
                        maxPrice = 500;
                        break;
                    case 'high':
                        minPrice = 1000;
                        break;
                }

                $.ajax({
                    url: 'fetch_products.php',
                    type: 'POST',
                    data: {
                        minPrice: minPrice,
                        maxPrice: maxPrice,
                        category: category,
                        search: search
                    },
                    success: function(data) {
                        $('#products').html(data);
                    }
                });
            }

            $('#search').on('input', function() {
                fetchProducts();
            });

            $('input[name="price_range"]').on('change', function() {
                fetchProducts();
            });

            $('#category').on('change', function() {
                fetchProducts();
            });

            fetchProducts(); // Initial fetch
        });
    </script>
</body>


</html>