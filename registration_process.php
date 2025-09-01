<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    include 'conn.php';

    // Function to send registration notification
    function sendRegistrationNotification($conn, $user_id, $showcase_id, $registration_id) {
        try {
            // Get user and event details
            $sql = "SELECT u.name, s.title 
                    FROM users u 
                    JOIN showcase s ON s.showcase_id = ?
                    WHERE u.user_id = ?";
                    
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $showcase_id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            
            if (!$data) {
                error_log("No user or showcase data found");
                return false;
            }
            
            // Create notification message
            $message = $data['name'] . " has registered for the event: " . $data['title'];
            
            // Insert into registration_notifications table using your existing structure
            $insert_sql = "INSERT INTO registration_notifications 
                          (registration_id, user_id, showcase_id, message, created_at, is_read, notification_type) 
                          VALUES (?, ?, ?, ?, NOW(), 0, 'admin_registration')";
                          
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iiis", 
                $registration_id,
                $user_id, 
                $showcase_id, 
                $message
            );
            
            $result = $insert_stmt->execute();
            if (!$result) {
                error_log("Failed to insert notification: " . $insert_stmt->error);
            }
            return $result;
            
        } catch (Exception $e) {
            error_log("Error sending registration notification: " . $e->getMessage());
            return false;
        }
    }

    // Retrieve form data
    $user_id = $_POST['user_id'];
    $showcase_id = $_POST['showcase_id'];
    $category = $_POST['category'];

    // Fetch the phone number from the users table using the user_id
    $phone_sql = "SELECT phone_number FROM users WHERE user_id = ?";
    $phone_stmt = $conn->prepare($phone_sql);
    $phone_stmt->bind_param("i", $user_id);
    $phone_stmt->execute();
    $phone_stmt->bind_result($phone_number);
    $phone_stmt->fetch();
    $phone_stmt->close();

    // Check if the payment proof file is uploaded
    if ($_FILES['payment']['error'] == UPLOAD_ERR_OK) {
        // Define the target directory to store uploaded files
        $target_dir = "payment/";

        // Get the name of the uploaded payment proof file
        $payment = basename($_FILES["payment"]["name"]);
        
        // Move the uploaded payment proof file to the target directory
        $payment_target_file = $target_dir . $payment;
        if (move_uploaded_file($_FILES["payment"]["tmp_name"], $payment_target_file)) {
            // Check if pictures are uploaded
            if (!empty($_FILES['pictures']['name'][0])) {
                // Define the target directory for pictures
                $pictures_target_dir = "uploads/";
                $picture_names = array();

                // Loop through each uploaded picture
                foreach ($_FILES['pictures']['name'] as $key => $picture_name) {
                    $picture_target_file = $pictures_target_dir . basename($_FILES["pictures"]["name"][$key]);
                    if (move_uploaded_file($_FILES["pictures"]["tmp_name"][$key], $picture_target_file)) {
                        // If file upload is successful, store the file name in the array
                        $picture_names[] = $picture_name;
                    } else {
                        // Log or display error message
                        echo "Sorry, there was an error uploading your picture.";
                    }
                }

                // Fetch the user_id and name from the users table
                $sql_user = "SELECT user_id, name FROM users WHERE user_id = ?";
                $stmt_user = $conn->prepare($sql_user);
                $stmt_user->bind_param("i", $user_id);
                $stmt_user->execute();
                $stmt_user->store_result(); // Store the result to check if any rows were returned

                if ($stmt_user->num_rows > 0) {
                    $stmt_user->bind_result($user_id, $name); // Fetch user_id and name
                    $stmt_user->fetch();
                } else {
                    error_log("User not found for user_id: " . $user_id);
                    // Handle the error, e.g., redirect or display an error message
                    echo "Error: User not found.";
                    exit; // Stop further execution
                }

                // Prepare SQL statement to insert data into the database
                $sql = "INSERT INTO registration (showcase_id, user_id, payment, pictures, category, phone_number, name) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $pictures_json = json_encode($picture_names);
                $stmt->bind_param("iisssss", $showcase_id, $user_id, $payment, $pictures_json, $category, $phone_number, $name);

                // Execute SQL statement
                if ($stmt->execute()) {
                    // Get the registration ID
                    $registration_id = $stmt->insert_id;
                    
                    // Send notification
                    if (sendRegistrationNotification($conn, $user_id, $showcase_id, $registration_id)) {
                        error_log("Registration notification sent successfully");
                    } else {
                        error_log("Failed to send registration notification");
                    }
                    
                    // Close prepared statement
                    $stmt->close();
                    
                    // Close database connection
                    $conn->close();
                    
                    // Redirect to success page
                    header("Location: registration_success.php?registration_id=" . $registration_id);
                    exit;
                } else {
                    // Display error message
                    echo "Error: Unable to register. Please try again later.";
                }
            } else {
                // Display error message if no pictures are uploaded
                echo "Error: No pictures uploaded.";
            }
        } else {
            // Display error message if the payment proof file upload fails
            echo "Sorry, there was an error uploading your payment proof file.";
        }
    } else {
        // Display error message if no payment proof file is uploaded
        echo "Error: No payment proof file uploaded.";
    }
} else {
    // Redirect to the registration form if accessed directly without form submission
    header("Location: registration.php");
    exit;
}
?>
