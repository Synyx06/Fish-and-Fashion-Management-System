<?php
session_start(); // Start the session

// Initialize the error variable
$error = "";

// Check if the reset code form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reset_code"])) {
    $enteredCode = $_POST["reset_code"];

    // Check if the entered code matches the stored reset code
    if (isset($_SESSION['reset_code']) && $enteredCode == $_SESSION['reset_code']) {
        // Redirect to the file for updating the password
        header("Location: reset_password.php");
        exit();
    } else {
        $error = "Incorrect reset code. Please try again.";
    }
}

// Check if the Resend code link is clicked
if (isset($_GET["resend"])) {
    // Generate a new random reset code
    $generatedResetCode = rand(100000, 999999);

    // Store the new reset code and current timestamp in the session
    $_SESSION['reset_code'] = $generatedResetCode;
    $_SESSION['reset_timestamp'] = time();

    // TODO: Send the email with the new reset code

    // Redirect to the current page to remove the query parameter
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Reset Code</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        /* Add your custom styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 400px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 10px;
            color: #333;
        }

        input {
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        p {
            color: red;
            margin-top: 10px;
        }

        .resend-code {
            margin-top: 10px;
            font-size: 14px;
        }

        #countdown {
            font-size: 14px;
            color: #333;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Enter Reset Code</h2>

        <?php if (!empty($error)) : ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="reset_code">Enter Reset Code:</label>
            <input type="text" id="reset_code" name="reset_code" required>
            <p class="resend-code">
                Didn't receive a code? 
                <a href="?resend" id="resendLink">Resend code</a>
                <span id="countdown"></span>
            </p>
            <br>
            <input type="submit" value="Verify Reset Code">
        </form>
    </div>

    <script>
        // Countdown timer
        var countdown = 30;
        var countdownElement = document.getElementById('countdown');
        var resendLink = document.getElementById('resendLink');

        function updateCountdown() {
            countdownElement.textContent = ' (Resend in ' + countdown + 's)';
            if (countdown === 0) {
                clearInterval(countdownInterval);
                countdownElement.textContent = '';
                resendLink.style.pointerEvents = 'auto'; // Enable the link
            }
            countdown--;
        }

        // Initial update
        updateCountdown();

        // Interval to update the countdown every second
        var countdownInterval = setInterval(updateCountdown, 1000);

        // Disable the link and start the countdown when clicked
        resendLink.addEventListener('click', function (event) {
            event.preventDefault();
            resendLink.style.pointerEvents = 'none'; // Disable the link
            countdown = 30;
            countdownInterval = setInterval(updateCountdown, 1000);
            // TODO: Implement the resend functionality
            // For now, simulate the resend functionality
            alert('Resending code...');
        });
    </script>
</body>
</html>
