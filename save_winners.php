<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['registration_id']) && isset($_POST['awards'])) {
        $registration_id = mysqli_real_escape_string($conn, $_POST['registration_id']);
        $awards = $_POST['awards']; // Assuming this is an array of award IDs
        $event_id = mysqli_real_escape_string($conn, $_POST['event_id']);
        $winner_name = mysqli_real_escape_string($conn, $_POST['winner_name']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Determine user_id using registration_id
            $user_query = "SELECT user_id FROM registration WHERE registration_id = '$registration_id'";
            $user_result = mysqli_query($conn, $user_query);
            $user_id = null;

            if (mysqli_num_rows($user_result) > 0) {
                $user_row = mysqli_fetch_assoc($user_result);
                $user_id = $user_row['user_id'];
            } else {
                echo "Error: Registration ID $registration_id not found.";
                exit;
            }
            
            // Insert new awards only if they don't already exist
            foreach ($awards as $award_id) {
                $award_id = mysqli_real_escape_string($conn, $award_id);
                
                // Check if the award already exists for this registration
                $check_query = "SELECT * FROM winners WHERE registration_id = '$registration_id' AND award_id = '$award_id'";
                $check_result = mysqli_query($conn, $check_query);

                if (mysqli_num_rows($check_result) == 0) {
                    // Insert into winners table if it doesn't exist
                    $query = "INSERT INTO winners (registration_id, award_id, showcase_id, winner_name, category) 
                              VALUES ('$registration_id', '$award_id', '$event_id', '$winner_name', '$category')";
                    mysqli_query($conn, $query);
                    
                    // Fetch the award_name using the award_id
                    $award_query = "SELECT award_name FROM category_awards WHERE award_id = '$award_id'";
                    $award_result = mysqli_query($conn, $award_query);
                    
                    if (mysqli_num_rows($award_result) > 0) {
                        $award_row = mysqli_fetch_assoc($award_result);
                        $award_name = $award_row['award_name'];
                        
                        // Prepare the message
                        $message = "Your entry $registration_id in event won an award of $award_name in the category of $category";
                        
                        // Insert notification into announce_winners table for the specific user
                        $notification_query = "INSERT INTO announce_winners (registration_id, user_id, message) VALUES ('$registration_id', '$user_id', '$message')";
                        mysqli_query($conn, $notification_query);
                    } else {
                        echo "Error: Award ID $award_id not found in category_awards.";
                    }
                }
            }
            
            // Commit transaction
            mysqli_commit($conn);
            echo "success";
        } catch (Exception $e) {
            // Rollback on error
            mysqli_rollback($conn);
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Please select at least one award";
        exit;
    }
} else {
    echo "Invalid request method";
    exit;
}
?> 