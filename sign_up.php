<?php
include('conn.php');

if (isset($_POST['register'])) {
    $name = $_POST["name"];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if the email already exists in the database
    $checkStmt = $conn->prepare("SELECT username FROM admin WHERE username = ?");
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $error_message =  "Error: Email already exists. Please use a different email.";
        $checkStmt->close();
    } else {
        // Check if the passwords match
        if ($password !== $confirm_password) {
            $error_message =  "Error: Passwords do not match. Please try again.";
        } else {
            // Check if the password meets the criteria
            if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
                $error_message =  "Password must contain at least 8 characters, including uppercase, lowercase, a number, and a special character (e.g., * , _ ).";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Get the current date and time
                $registration_date = date('Y-m-d H:i:s');

                // Create a prepared statement with placeholders
                $stmt = $conn->prepare("INSERT INTO admin (name, username, password, registration_date) VALUES (?, ?, ?, ?)");

                // Bind parameters to the statement
                $stmt->bind_param("ssss", $name, $username, $hashed_password, $registration_date);

                if ($stmt->execute()) {
                    header("location: log_in.php");
                } else {
                    $error_message = "Error: " . $stmt->error;
                }

                // Close the statement
                $stmt->close();
            }
        }
    }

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
        body {
            background-color: #e0fbfc;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        .card-header {
            background-color: whitesmoke;
        }

        .slanted-container {
            display: flex;
            align-items: stretch;
            position: relative;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 50%;
            position: relative;
            overflow: hidden;
            /* Ensure overflow is hidden */
        }

        #slanted {
            position: absolute;
            width: 95%;
            height: 100%;
            background-color: #98c1d9;
            clip-path: polygon(40% 0%, 100% 0, 100% 100%, 0% 100%);
            z-index: 0;
            /* Ensure the slanted background is behind the logo */
            border-radius: 0 25px 25px 0;
        }

        .logo-container img {
            position: relative;
            z-index: 1;
            /* Ensure the logo is above the slanted background */
            width: 100%;
            height: auto;
            border-radius: 0 25px 25px 0;
        }

        .input-group .form-control {
            border-radius: 25px; /* Rounded corners for input fields */
        }

        .input-group-text {
            border-radius: 25px; /* Rounded corners for icons */
            background-color:#98c1d9 ; /* Optional: Background color for icon container */
        }

        .input-group-text .fas {
            border-radius: 50%; /* Fully rounded icons */
           
        }

        .btn-outline-secondary {
            border-radius: 25px; /* Rounded corners for the button */
        }

        .btn-outline-secondary .fas {
            border-radius: 50%; /* Fully rounded icon */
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

                                            <p class="text-center h1 fw-bold mb-4 mt-3 mx-1 mx-md-4">Sign up as Admin</p>

                                            <?php
                                            // Display error messages here
                                            if (isset($error_message)) {
                                                echo '<div class="alert alert-danger" role="alert">' . $error_message . '</div>';
                                            }
                                            ?>

                                            <form action="" method="POST">

                                                <div class="input-group mt-3">
                                                    <span class="input-group-text" >
                                                        <i class="fas fa-user " style="color: black;"></i>
                                                    </span>
                                                    <input type="text" class="form-control" name="name" placeholder="Admin Name" />
                                                </div>

                                                <div class="input-group mt-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-envelope" style="color: black;"></i>
                                                    </span>
                                                    <input type="text" class="form-control" name="username" placeholder="Admin Email" />
                                                </div>

                                                <div class="input-group mt-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-lock" style="color: black;"></i>
                                                    </span>
                                                    <input type="password" class="form-control" name="password" placeholder="Password" id="password" />
                                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordBtn">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>

                                                <div class="input-group mt-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-key" style="color: black;"></i>
                                                    </span>
                                                    <input type="password" class="form-control" name="confirm_password" placeholder="Repeat your Password" />
                                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasswordBtn">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>

                                                <div class="input-group mt-3">
                                                    <div class="form-check mb-3">
                                                        <input class="form-check-input me-2 ml-2" type="checkbox" value="" id="form2Example3c" required />
                                                        <label class="form-check-label ml-4" for="form2Example3">
                                                            I agree all statements in <a href="#!">Terms of service</a>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                                    <button type="submit" class="btn btn-primary btn-lg btn-block" name="register" style="border-radius: 20px 20px 20px 20px ; width:200px">
                                                    Register</button>
                                                </div>
                                                <center>
                                                    <p>Already Have an Account?
                                                        <a href="log_in.php">Log In</a>
                                                    </p>
                                                </center>

                                            </form>

                                        </div>
                                        <div class="logo-container col-md-10 col-lg-3 col-xl-7 d-flex order-1 order-lg-2 text-center">
                                            <div id="slanted"></div>
                                            <img src="log.png" class="img-responsive" alt="Sample image">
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