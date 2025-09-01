<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'conn.php';

// Include SweetAlert CSS and JS
echo '
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
';

// Assuming user ID is stored in session upon login
$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT name, profile_picture FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $profile_picture);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $winners_notif_id = intval($_POST['winners_notif_id']);
    $delivery_method = $_POST['delivery_method'];
    $delivery_address = isset($_POST['delivery_address']) ? $_POST['delivery_address'] : null;
    $user_id = $_SESSION['user_id'];
    $delivery_fee = ($delivery_method === 'delivery') ? 200 : 0;

    // First, get the auction_id and bid_amount from winners_notification
    $fetch_sql = "SELECT auction_id, bid_amount FROM winners_notification WHERE winners_notif_id = ?";
    $fetch_stmt = $conn->prepare($fetch_sql);
    $fetch_stmt->bind_param("i", $winners_notif_id);
    $fetch_stmt->execute();
    $result = $fetch_stmt->get_result();
    $notification_data = $result->fetch_assoc();

    if (!$notification_data) {
        $_SESSION['error_message'] = "Could not find notification data";
        header("Location: bid_payment.php?winners_notif_id=" . $winners_notif_id);
        exit();
    }

    // Handle file upload
    if (isset($_FILES['proof_of_payment']) && $_FILES['proof_of_payment']['error'] === 0) {
        $upload_dir = 'payment_proofs/';
        $file_extension = pathinfo($_FILES['proof_of_payment']['name'], PATHINFO_EXTENSION);
        $file_name = 'payment_' . time() . '_' . $winners_notif_id . '.' . $file_extension;
        $upload_path = $upload_dir . $file_name;

        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['proof_of_payment']['tmp_name'], $upload_path)) {
            // Calculate estimated delivery date (7 days from now for delivery method)
            $estimated_delivery = null;
            if ($delivery_method === 'delivery') {
                $estimated_delivery = date('Y-m-d', strtotime('+7 days'));
            }

            // Insert into bid_payment table
            $sql = "INSERT INTO bid_payment (
                        auctions_id,
                        user_id,
                        bid_amount,
                        proof_of_payment,
                        delivery_method,
                        delivery_address,
                        payment_date,
                        status,
                        delivery_fee,
                        estimated_delivery_date
                    ) VALUES (?, ?, ?, ?, ?, ?, NOW(), 'processing', ?, ?)";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                $_SESSION['error_message'] = "Database error: " . $conn->error;
                header("Location: bid_payment.php?winners_notif_id=" . $winners_notif_id);
                exit();
            }

            $stmt->bind_param(
                "iidsssis",
                $notification_data['auction_id'],
                $user_id,
                $notification_data['bid_amount'],
                $file_name,
                $delivery_method,
                $delivery_address,
                $delivery_fee,
                $estimated_delivery
            );

            if ($stmt->execute()) {
                // Check if notification already exists
                $payment_id = $conn->insert_id;
                $check_notification_sql = "SELECT COUNT(*) as count FROM bid_payment_notifications WHERE payment_id = ?";
                $check_stmt = $conn->prepare($check_notification_sql);
                $check_stmt->bind_param("i", $payment_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                $check_row = $check_result->fetch_assoc();

                if ($check_row['count'] == 0) {
                    // Insert notification into bid_payment_notifications table
                    $notification_message = $name . " has successfully submitted the payment of ₱" . number_format($notification_data['bid_amount'], 2) . " for auction ID: " . $notification_data['auction_id'] . ".";

                    $insert_notification_sql = "INSERT INTO bid_payment_notifications (
                                                    auctions_id, 
                                                    user_id, 
                                                    payment_id, 
                                                    message, 
                                                    created_at, 
                                                    is_read, 
                                                    bid_amount, 
                                                    notification_type
                                                ) VALUES (?, ?, ?, ?, NOW(), 0, ?, 'payment_confirmation')";
                    $notify_stmt = $conn->prepare($insert_notification_sql);

                    if (!$notify_stmt) {
                        throw new Exception("Prepare failed: " . $conn->error);
                    }

                    $notify_stmt->bind_param(
                        "iiisd",
                        $notification_data['auction_id'],
                        $user_id,
                        $payment_id,
                        $notification_message,
                        $notification_data['bid_amount']
                    );

                    if (!$notify_stmt->execute()) {
                        throw new Exception("Failed to create bid payment notification: " . $notify_stmt->error);
                    }
                }

                // Update winners_notification status
                $update_sql = "UPDATE winners_notification SET payment_status = 'processing' WHERE winners_notif_id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $winners_notif_id);
                $update_stmt->execute();

                // Prepare the receipt link
                $receipt_link = "view_receipt.php?payment_id=" . $payment_id;

                // Redirect to user_payments.php with a success message and receipt link
                header("Location: user_payments.php?success=1&receipt_link=" . urlencode($receipt_link));
                exit();
            } else {
                $_SESSION['error_message'] = "Error uploading file";
                header("Location: bid_payment.php?winners_notif_id=" . $winners_notif_id);
                exit();
            }
        } else {
            $_SESSION['error_message'] = "Error uploading file";
            header("Location: bid_payment.php?winners_notif_id=" . $winners_notif_id);
            exit();
        }
    } else {
        $_SESSION['error_message'] = "Please upload proof of payment";
        header("Location: bid_payment.php?winners_notif_id=" . $winners_notif_id);
        exit();
    }
} else {
    $_SESSION['error_message'] = "Invalid request method";
    header("Location: user_payments.php");
    exit();
}
