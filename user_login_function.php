<?php
session_start();


// Check if the user is already locked out
if (isset($_SESSION['lockout']) && time() < $_SESSION['lockout']) {
    $remaining_time = $_SESSION['lockout'] - time();
    echo "You have been temporarily locked out. Please try again later. Remaining time: " . gmdate("H:i:s", $remaining_time);
    exit();
}

// Check if "Remember Me" is set
$remember_me = false;
if (isset($_POST['remember_me'])) {
    $remember_me = true;
}

// Get username and password from the form
if (isset($_POST['save'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Prepare a SQL statement to retrieve the user's hashed password
    $sql = "SELECT username, password FROM users WHERE username= ?";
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

            /// Redirect to the user.php page upon successful login
            header("Location: user.php");
            exit();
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


// log in history

function logEvent($event, $username)
{
    $logFile = 'login_history.txt';
    $logMessage = "[" . date('Y-m-d') . " " . date('H:i:s') . "] " . $event . " - username: " . $username . "\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
}
?>