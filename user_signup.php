<?php
include('conn.php');

$name = $username = $password = $confirm_password = $barangay = $block_and_lot = $zip_code = $subdivision = $phone_number = "";
$name_error = $username_error = $password_error = $confirm_password_error = $barangay_error = $block_and_lot_error = $zip_code_error = $subdivision_error = $phone_number_error = "";

if (isset($_POST['register'])) {
    $name = $_POST["name"];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $barangay = $_POST['barangay'];
    $block_and_lot = $_POST['block_and_lot'];
    $zip_code = $_POST['zip_code'];
    $subdivision = $_POST['subdivision'];
    $phone_number = $_POST['phone_number'];

    // Check if the email already exists in the database
    $checkStmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $username_error =  "Error: Email already exists. Please use a different email.";
    } else {
        // Check if the passwords match
        if ($password !== $confirm_password) {
            $confirm_password_error =  "Error: Passwords do not match. Please try again.";
        } else {
            // Check if the password meets the criteria
            if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
                $password_error =  "Password must contain at least 8 characters, including uppercase, lowercase, a number, and a special character (e.g., * , _ ).";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Get the current date and time
                $registration_date = date('Y-m-d H:i:s');

                // Validate phone number (optional)
                if (!empty($phone_number) && !preg_match('/^[0-9]{10}$/', $phone_number)) {
                    $phone_number_error = "Invalid phone number format. Please enter a valid phone number.";
                }

                // Create a prepared statement with placeholders
                $stmt = $conn->prepare("INSERT INTO users (name, username, password, registration_date, barangay, block_and_lot, zip_code, subdivision, phone_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

                // Bind parameters to the statement
                $stmt->bind_param("sssssssss", $name, $username, $hashed_password, $registration_date, $barangay, $block_and_lot, $zip_code, $subdivision, $phone_number);

                if ($stmt->execute()) {
                    header("location: user_login.php");
                } else {
                    $error_message = "Error: " . $stmt->error;
                }

                // Close the statement
                $stmt->close();
            }
        }
    }

    $checkStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="css/docs.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <title>Sign Up</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        .card-header {
            background-color: whitesmoke;
        }
    </style>
</head>

<body>
    <div class="container mt-2">
        <form action="" method="POST">
            <section class="vh-100">
                <div class="container h-100">
                    <div class="row d-flex justify-content-center align-items-center h-100">
                        <div class="col-lg-12 col-xl-11">
                            <div class="card text-black" style="border-radius: 25px;">
                                <div class="card-body p-md-1 ml-5">
                                    <div class="row justify-content-center">
                                        <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                                            <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4">Sign up</p>

                                            <?php
                                            // Display error messages here
                                            if (!empty($username_error)) {
                                                echo '<div class="alert alert-danger" role="alert">' . $username_error . '</div>';
                                            }
                                            ?>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-user " style="color: black;"></i>
                                                </span>
                                                <input type="text" class="form-control <?= !empty($name_error) ? 'is-invalid' : '' ?>" name="name" placeholder="Your Name" value="<?= htmlspecialchars($name) ?>" />
                                                <?php if (!empty($name_error)) echo '<div class="invalid-feedback">' . $name_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-envelope" style="color: black;"></i>
                                                </span>
                                                <input type="text" class="form-control <?= !empty($username_error) ? 'is-invalid' : '' ?>" name="username" placeholder="Your Email" value="<?= htmlspecialchars($username) ?>" />
                                                <?php if (!empty($username_error)) echo '<div class="invalid-feedback">' . $username_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-lock" style="color: black;"></i>
                                                </span>
                                                <input type="password" class="form-control <?= !empty($password_error) ? 'is-invalid' : '' ?>" name="password" placeholder="Password" id="password" />
                                                <?php if (!empty($password_error)) echo '<div class="invalid-feedback">' . $password_error . '</div>'; ?>
                                                <button class="btn btn-outline-secondary" type="button" id="togglePasswordBtn">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-key" style="color: black;"></i>
                                                </span>
                                                <input type="password" class="form-control <?= !empty($confirm_password_error) ? 'is-invalid' : '' ?>" name="confirm_password" placeholder="Repeat your Password" />
                                                <?php if (!empty($confirm_password_error)) echo '<div class="invalid-feedback">' . $confirm_password_error . '</div>'; ?>
                                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasswordBtn">
                                                    <i class="fas fa-eye"></i>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-map-marker-alt" style="color: black;"></i>
                                                </span>
                                                <input type="text" class="form-control <?= !empty($barangay_error) ? 'is-invalid' : '' ?>" name="barangay" placeholder="Barangay" value="<?= htmlspecialchars($barangay) ?>" />
                                                <?php if (!empty($barangay_error)) echo '<div class="invalid-feedback">' . $barangay_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-map-marker-alt" style="color: black;"></i>
                                                </span>
                                                <input type="text" class="form-control <?= !empty($block_and_lot_error) ? 'is-invalid' : '' ?>" name="block_and_lot" placeholder="Block and Lot" value="<?= htmlspecialchars($block_and_lot) ?>" />
                                                <?php if (!empty($block_and_lot_error)) echo '<div class="invalid-feedback">' . $block_and_lot_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-map-marker-alt" style="color: black;"></i>
                                                </span>
                                                <input type="text" class="form-control <?= !empty($zip_code_error) ? 'is-invalid' : '' ?>" name="zip_code" placeholder="Zip Code" value="<?= htmlspecialchars($zip_code) ?>" />
                                                <?php if (!empty($zip_code_error)) echo '<div class="invalid-feedback">' . $zip_code_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-map-marker-alt" style="color: black;"></i>
                                                </span>
                                                <input type="text" class="form-control <?= !empty($subdivision_error) ? 'is-invalid' : '' ?>" name="subdivision" placeholder="Subdivision or Purok" value="<?= htmlspecialchars($subdivision) ?>" />
                                                <?php if (!empty($subdivision_error)) echo '<div class="invalid-feedback">' . $subdivision_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <span class="input-group-text">
                                                    <i class="fas fa-phone" style="color: black;"></i>
                                                </span>
                                                <input type="number" class="form-control" name="phone_number" placeholder="Phone Number" value="<?= $phone_number ?>" />
                                                <?php if (!empty($phone_number_error)) echo '<div class="invalid-feedback">' . $phone_number_error . '</div>'; ?>
                                            </div>

                                            <div class="input-group mt-3">
                                                <div class="form-check mb-5">
                                                    <input class="form-check-input me-2 ml-2" type="checkbox" value="" id="form2Example3c" required />
                                                    <label class="form-check-label ml-4" for="form2Example3">
                                                        I agree all statements in <a href="#!">Terms of service</a>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                                <button type="submit" class="btn btn-primary btn-lg btn-block" name="register">Register</button>
                                            </div>
                                            <center>
                                                <p>Already Have an Account?
                                                    <a href="user_login.php">Log In</a>
                                                </p>
                                            </center>

                                        </div>
                                        <div class="col-md-10 col-lg-3 col-xl-7 d-flex order-1 order-lg-2 text-center">
                                            <img src="logos.png" class="img-responsive" alt="Sample image" style="height:100%; width:101%; border-radius:0 25px 25px 0;">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </div>

    <!-- Bootstrap JS and dependencies (optional, but useful for some features) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('togglePasswordBtn').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });

        document.getElementById('toggleConfirmPasswordBtn').addEventListener('click', function() {
            const confirmPasswordInput = document.getElementsByName('confirm_password')[0];
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
        });
    </script>
</body>

</html>
