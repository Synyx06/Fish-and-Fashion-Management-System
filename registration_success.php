<?php
// Database connection
include 'conn.php';

// Fetch the registration details from the database
if (isset($_GET['registration_id'])) {
    $registration_id = $_GET['registration_id'];
    
    // Prepare SQL statement to retrieve registration details
    $sql = "SELECT * FROM registration WHERE registration_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $registration_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Registration details
        $name = $row['name'];
        $tanks = $row['tanks'];
        $phone_number = $row['phone_number'];
        $pictures = json_decode($row['pictures'], true); // Decode JSON string to array
        $payment_image = $row['payment']; // Retrieve the payment image filename
    } else {
        die("Registration not found.");
    }
} else {
    die("Registration ID is missing.");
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
    <title>Registration Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 20px 0;
        }
        section {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
        }
        img {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            margin-top: 20px;
        }
        footer {
            text-align: center;
            margin-top: 20px;
        }
        footer a {
            color: #333;
            text-decoration: none;
        }
    </style>
</head>
<body>
    
    <header>
        <h1>Registration Successful</h1>
    </header>
    <section>
    <a href="user_events.php" class="btn btn-primary">
    <i class="fa-solid fa-arrow-left"></i>
</a>
        <h2>Summary of Your Registration:</h2>
        <p>Name: <?php echo $name; ?></p>
        <?php if (!empty($pictures)): ?>
            <p>Uploaded Pictures:</p>
            <div>
                <?php foreach ($pictures as $picture): ?>
                    <img src="uploads/<?php echo $picture; ?>" alt="Uploaded Picture">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($payment_image)): ?>
            <p>Payment Image:</p>
            <img src="payment/<?php echo $payment_image; ?>" alt="Payment Image">
        <?php endif; ?>
    </section>
    <footer>
    </footer>
</body>
</html>


<?php
// Close prepared statement
$stmt->close();

// Close database connection
$conn->close();
?>
