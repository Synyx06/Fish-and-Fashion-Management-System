<?php
session_start();
include 'conn.php'; // Include the database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user ID from session
$user_id = $_SESSION['user_id'];

// Fetch user details
$query = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$user = $query->get_result()->fetch_assoc();

$error_message = ''; // Initialize an error message variable
$success_message = ''; // Initialize a success message variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update password
    if (isset($_POST['update_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        if (!empty($current_password) && !empty($new_password)) {
            if (password_verify($current_password, $user['password'])) {
                $new_password_hashed = password_hash($new_password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $stmt->bind_param("si", $new_password_hashed, $user_id);
                $stmt->execute();
                $success_message = 'Password updated successfully.';
            } else {
                $error_message = 'Current password is incorrect.';
            }
        } else {
            $error_message = 'Please fill out both password fields.';
        }
    }

    // Update profile details
    if (isset($_POST['update_profile'])) {
        $barangay = $_POST['barangay'];
        $block_and_lot = $_POST['block_and_lot'];
        $zip_code = $_POST['zip_code'];
        $subdivision = $_POST['subdivision'];
        $stmt = $conn->prepare("UPDATE users SET barangay = ?, block_and_lot = ?, zip_code = ?, subdivision = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $barangay, $block_and_lot, $zip_code, $subdivision, $user_id);
        $stmt->execute();
        $success_message = 'Profile updated successfully.';
    }

    // Update profile picture
    if (isset($_POST['cropped_image'])) {
        $data = $_POST['cropped_image'];
        list(, $data) = explode(',', $data); // Get the base64 encoded data
        $data = base64_decode($data);

        // Ensure the uploads directory exists
        if (!is_dir('profiles')) {
            mkdir('profiles', 0755, true);
        }

        // Generate a unique filename using a combination of the current timestamp and a random string
        $unique_name = uniqid() . '_' . time() . '.png';

        // Set the file path for the profile picture
        $profile_picture = 'profiles/' . $unique_name;

        // Save the profile picture to the server
        file_put_contents($profile_picture, $data);


        $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE user_id = ?");
        $stmt->bind_param("si", $profile_picture, $user_id);
        $stmt->execute();

        $success_message = 'Profile picture updated successfully.';
    }

    // Redirect to avoid form resubmission
    if (!empty($success_message)) {
        header("Location: user_profile.php?success=" . urlencode($success_message));
        exit();
    }
}

if (isset($_GET['success'])) {
    $success_message = $_GET['success'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">

    <title>User Profile</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        input[type="text"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            cursor: pointer;
            font-size: 18px;
            color: #888;
        }

        button {
            background-color: #5cb85c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

  

        .message {
            text-align: center;
            margin-bottom: 10px;
        }

        .error-message {
            color: red;
        }

        .success-message {
            color: green;
        }

        img {
            display: block;
            margin: 10px auto;
            border-radius: 50%;
        }

        .cropper-container {
            margin: 20px 0;
            text-align: center;
        }

        .cropper-container img {
            max-width: 100%;
        }
    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <?php include 'user_navbar.php'; ?>
        <!-- Main Content -->
        <div id="content">


            <div class="container">

                <h1>Profile</h1>
                <?php if (!empty($error_message)): ?>
                    <div class="message error-message"><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>
                <?php if (!empty($success_message)): ?>
                    <div class="message success-message"><?= htmlspecialchars($success_message) ?></div>
                <?php endif; ?>

                <!-- Change Password Form -->
                <form method="post">
                    <h2>Change Password</h2>
                    <div class="password-container">
                        <input type="password" name="current_password" id="current_password" placeholder="Current Password" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility('current_password')"></i>
                    </div>
                    <div class="password-container">
                        <input type="password" name="new_password" id="new_password" placeholder="New Password" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility('new_password')"></i>
                    </div>
                    <button type="submit" name="update_password">Update Password</button>
                </form>

                <!-- Update Profile Picture Form -->
                <form method="post" enctype="multipart/form-data">
                    <h2>Profile Picture</h2>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                    <div class="cropper-container">
                        <img id="cropper_image" style="display:none;">
                    </div>
                    <button type="button" id="crop_button">Crop & Upload</button>
                    <input type="hidden" id="cropped_image" name="cropped_image">
                </form>

                <!-- Display Profile Picture -->
                <?php if (!empty($user['profile_picture'])): ?>
                    <img src="<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile Picture" width="100">
                <?php else: ?>
                    <p>No profile picture available.</p>
                <?php endif; ?>

                <!-- Update Profile Details Form -->
                <form method="post">
                    <h2>Update Profile</h2>
                    <label>Barangay:</label>
                    <input type="text" name="barangay" value="<?= htmlspecialchars($user['barangay']) ?>" required>
                    <label>Block and Lot:</label>
                    <input type="text" name="block_and_lot" value="<?= htmlspecialchars($user['block_and_lot']) ?>" required>
                    <label>Zip Code:</label>
                    <input type="text" name="zip_code" value="<?= htmlspecialchars($user['zip_code']) ?>" required>
                    <label>Subdivision:</label>
                    <input type="text" name="subdivision" value="<?= htmlspecialchars($user['subdivision']) ?>" required>
                    <button type="submit" name="update_profile">Update Profile</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(id) {
            const passwordInput = document.getElementById(id);
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            passwordInput.nextElementSibling.classList.toggle('fa-eye-slash');
        }

        // Image cropper
        var cropper;
        var image = document.getElementById('cropper_image');

        document.getElementById('profile_picture').addEventListener('change', function(event) {
            var files = event.target.files;
            var done = function(url) {
                image.src = url;
                image.style.display = 'block';
                if (cropper) {
                    cropper.destroy();
                }
                cropper = new Cropper(image, {
                    aspectRatio: 1, // Ensures the crop area is square
                    viewMode: 1,
                });
            };

            if (files && files.length > 0) {
                var reader = new FileReader();
                reader.onload = function(event) {
                    done(reader.result);
                };
                reader.readAsDataURL(files[0]);
            }
        });

        document.getElementById('crop_button').addEventListener('click', function() {
            var canvas = cropper.getCroppedCanvas({
                width: 180,
                height: 180,
                fillColor: '#fff',
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high'
            });
            canvas.toBlob(function(blob) {
                var reader = new FileReader();
                reader.readAsDataURL(blob);
                reader.onloadend = function() {
                    document.getElementById('cropped_image').value = reader.result;
                    document.forms[1].submit();
                };
            });
            this.disabled = true; // Disable the button to prevent multiple submissions
        });
    </script>
</body>

</html>