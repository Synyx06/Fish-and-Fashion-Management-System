<?php
include 'conn.php';

if (isset($_POST['registration_id']) && isset($_POST['awards'])) {
    $registration_id = mysqli_real_escape_string($conn, $_POST['registration_id']);
    $awards = $_POST['awards']; // Assuming this is an array of award IDs

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Prepare to insert new awards
        foreach ($awards as $award_id) {
            $award_id = mysqli_real_escape_string($conn, $award_id);

            // Check if the award already exists for this registration
            $check_query = "SELECT * FROM winners WHERE registration_id = '$registration_id' AND award_id = '$award_id'";
            $check_result = mysqli_query($conn, $check_query);

            if (mysqli_num_rows($check_result) == 0) {
                // Insert into winners table if it doesn't exist
                $query = "INSERT INTO winners (registration_id, award_id) VALUES ('$registration_id', '$award_id')";
                mysqli_query($conn, $query);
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
    echo "error: missing data";
}

// Fetch current awards for the user
$current_awards_query = "SELECT ca.award_name FROM winners w 
                          JOIN category_awards ca ON w.award_id = ca.award_id 
                          WHERE w.registration_id = '$registration_id'";
$current_awards_result = mysqli_query($conn, $current_awards_query);

$current_awards = [];
while ($row = mysqli_fetch_assoc($current_awards_result)) {
    $current_awards[] = $row['award_name'];
}

// Display current awards
$current_awards_list = implode(", ", $current_awards);
echo "Current Awards: " . ($current_awards_list ?: "No awards");
?> 