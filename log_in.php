<?php
session_start();
include('conn.php');

// Check if the user is already locked out
if (isset($_SESSION['lockout']) && time() < $_SESSION['lockout']) {
    $remaining_time = $_SESSION['lockout'] - time();
    echo "You have been temporarily locked out. Please try again later. Remaining time: " . gmdate("H:i:s", $remaining_time);
    exit();
}

// Check if "Remember Me" is set
$remember_me = isset($_POST['remember_me']) ? true : false;

// Initialize error message variable
$error_message = '';

// Get username and password from the form
if (isset($_POST['save'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Prepare a SQL statement to retrieve the user's hashed password and admin_id
    $sql = "SELECT admin_id, username, password FROM admin WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row["password"];

        if (password_verify($password, $hashed_password)) {
            $_SESSION["loggedin"] = true;
            $_SESSION["username"] = $username;
            $_SESSION['admin_id'] = $row['admin_id']; // Store admin_id in the session
            $_SESSION['login_attempts'] = 0; // Reset login attempts on successful login

            // Log successful login
            logEvent('Login Successful', $username);

            // Set cookies if "Remember Me" is checked
            if ($remember_me) {
                setcookie('username', $username, time() + (30 * 24 * 60 * 60), '/');
                setcookie('password', $password, time() + (30 * 24 * 60 * 60), '/');
            } else {
                // Clear cookies if "Remember Me" is not checked
                setcookie('username', '', time() - 3600, '/');
                setcookie('password', '', time() - 3600, '/');
            }

            // Display SweetAlert upon successful login
            echo '<script type="text/javascript">';
            echo '  document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Success!",
                    text: "Successfully logged in!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1000, // Set the timer for 1 second
                }).then(() => {
                    window.location.href = "sample.php"; // Redirect to the desired page
                });
            });';
            echo '</script>';
        } else {
            // Increment failed login attempts
            if (!isset($_SESSION['login_attempts'])) {
                $_SESSION['login_attempts'] = 1;
            } else {
                $_SESSION['login_attempts']++;
            }

            // Log unsuccessful login attempt
            logEvent('Login Failed', $username);

            // Check if the user should be locked out
            if ($_SESSION['login_attempts'] >= 3) {
                $_SESSION['lockout'] = time() + 60 * 1; // Lockout for 1 minute
                echo "You have reached the maximum number of login attempts. Please try again later.";
                exit();
            }

            $error_message = "Incorrect password. Please try again. You have " . (3 - $_SESSION['login_attempts']) . " attempts left.";
        }
    } else {
        $error_message = "Username not found. Please try again.";
    }

    // Close the database connection
    $stmt->close();
    $conn->close();
}

// Log in history
function logEvent($event, $username)
{
    $logFile = 'login_history.txt';
    $logMessage = "[" . date('Y-m-d') . " " . date('H:i:s') . "] " . $event . " - username: " . $username . "\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="css/docs.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <title>Login</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-... your integrity hash here ..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Add custom styles here if needed */
        body {
            background-image: url("backs.jpg");
            background-color: rgba(0, 0, 0, 0.5);
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center center;
            background-blend-mode: overlay;
        }

        .container {
            margin-top: 100px;
        }

        .form-container {
            max-width: 400px;
            margin: auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            border: none;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0px;
            left: 50%;
            transform: translateX(-50%);
            width: 300px;
            height: 150px;
            background-color: black;
            border-bottom-left-radius: 180px;
            border-bottom-right-radius: 180px;
        }

        .card-header {
            background-color: rgb(152, 193, 217, 0.7);
            position: relative;
            margin-top: 130px;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0px;
            left: 50%;
            transform: translateX(-50%);
            width: 320px;
            height: 160px;
            background-color: rgba(0, 0, 0, 0.1);
            border-bottom-left-radius: 180px;
            border-bottom-right-radius: 180px;
        }

        .card-body {
            padding: 20px;
        }

        .form-check {
            margin-top: 10px;
        }

        .floatingPassword {
            display: flex;
            align-items: center;
        }

        .eyeIcon.src {
            height: 35px;
            width: 75px;
        }

        .logo {
            width: 300px;
            height: auto;
        }

        .logodiv {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo {
            position: absolute;
            top: 5px;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #f39c12;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            border: black solid 1px;
        }

        .form-control {
            border-radius: 25px;
        }

        .input-group-text {
            border-radius: 25px;
        }

        .btn {
            width: 150px;
            border-radius: 25px;
        }
    </style>
</head>

<body>
    <div class="container mt-3">
        <form action="" method="POST">
            <div class="row justify-content-center mb-5">
                <div class="col-sm-6">
                    <div style="padding: 15px;">
                        <div class="card-header" style="border-radius: 3%;">
                            <span>
                                <img src="logos.png" alt="Logo" class="logo ">
                            </span>
                            <a href="page.php">
                                <i class="fa fa-chevron-circle-left" aria-hidden="true" style="color: white;"></i>
                                <span class="ass" style="color: white;">Back</span>
                            </a>
                            <span>
                                <h2 class="h2" style="display: flex; justify-content:center; align-items:center; margin-top:150px;">Log In as Admin to</h2>
                            </span>
                            <h1 style="display: flex; justify-content:center; align-items:center;"> Fins & Fashion</h1>
                            <div class="form-floating" style="margin:20px">
                                <input type="email" name="username" class="form-control" id="floatingInput" placeholder="name@example.com" value="<?php echo isset($_COOKIE['username']) ? $_COOKIE['username'] : ''; ?>">
                                <label for="floatingInput">Username</label>
                            </div>
                            <div class="form-floating" style="margin: 20px; position: relative;">
                                <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" value="<?php echo isset($_COOKIE['password']) ? $_COOKIE['password'] : ''; ?>">
                                <label for="floatingPassword">Password</label>
                                <i id="togglePasswordBtn" class="fas fa-eye toggle-password" style="height: 40px; width: 65px; position: absolute; right: 0px; top: 70%; transform: translateY(-50%);"></i>
                            </div>

                            <!-- Add this script to handle the password visibility toggle -->
                            <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                    $('#togglePasswordBtn').click(function() {
                                        const passwordInput = $('#floatingPassword');
                                        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
                                        passwordInput.attr('type', type);

                                        // Change the eye icon based on password visibility
                                        if (type === 'password') {
                                            $('#togglePasswordBtn').removeClass('fa-eye-slash').addClass('fa-eye');
                                        } else {
                                            $('#togglePasswordBtn').removeClass('fa-eye').addClass('fa-eye-slash');
                                        }
                                    });
                                });
                            </script>

                            <div class="form-row" style="margin:20px;">
                                <div class="col-sm-6 mt-2">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="rememberMe" name="remember_me" <?php echo isset($_COOKIE['username']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="rememberMe">Remember Me</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row justify-content-center text-center">
                                <div class="col-12 mb-1">
                                    <button type="submit" class="btn btn-primary btn-lg" name="save">Login</button>
                                </div>
                                <div class="col-12 mb-1">
                                    <a href="verification.php" class="btn btn-link" style="color: white;">Forgot Password</a>
                                </div>
                                <div class="col-12">
                                    <p>
                                        Didn't have an account?
                                        <a href="sign_up.php" style="color: white;"> Sign Up</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

              <!-- Display error message if not empty -->
<?php if (!empty($error_message)) : ?>
    <div class="alert alert-danger" role="alert" style="width:60%;">
        <?php echo $error_message; ?>
    </div>
<?php endif; ?>
            </div>
        </form>
    </div>

    <script src="path/to/jquery.min.js"></script>
    <script src="path/to/bootstrap.bundle.min.js"></script>
</body>
</html>
