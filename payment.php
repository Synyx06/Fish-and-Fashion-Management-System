<?php
session_start();
include 'conn.php';

// Add these lines at the top after session_start()
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Add this to check if form is being submitted
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
}

// Fetch all delivery payments
$sql_delivery = "SELECT bp.*, 
        a.fish_name, 
        u.name as user_name,
        CASE 
            WHEN bp.delivery_method = 'delivery' THEN 200
            ELSE 0 
        END as delivery_fee,
        CASE 
            WHEN bp.delivery_method = 'delivery' THEN bp.bid_amount + 200
            ELSE bp.bid_amount 
        END as total_amount
        FROM bid_payment bp
        JOIN auctions a ON bp.auctions_id = a.auctions_id
        JOIN users u ON bp.user_id = u.user_id
        WHERE bp.delivery_method = 'delivery'
        ORDER BY bp.payment_date DESC";

$result_delivery = $conn->query($sql_delivery);

// Fetch all pickup payments
$sql_pickup = "SELECT bp.*, 
        a.fish_name, 
        u.name as user_name,
        0 as delivery_fee,
        bp.bid_amount as total_amount
        FROM bid_payment bp
        JOIN auctions a ON bp.auctions_id = a.auctions_id
        JOIN users u ON bp.user_id = u.user_id
        WHERE bp.delivery_method = 'pickup'
        ORDER BY bp.payment_date DESC";

$result_pickup = $conn->query($sql_pickup);

// Handle status update
if(isset($_POST['update_status'])) {
    $payment_id = $_POST['payment_id'];
    $new_status = $_POST['status'];
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Update payment status
        $update_sql = "UPDATE bid_payment SET status = ? WHERE payment_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("si", $new_status, $payment_id);
        
        if($stmt->execute()) {
            // Get payment details for notification
            $notify_sql = "SELECT bp.*, a.fish_name, u.user_id, u.name as user_name
                         FROM bid_payment bp 
                         JOIN auctions a ON bp.auctions_id = a.auctions_id 
                         JOIN users u ON bp.user_id = u.user_id 
                         WHERE bp.payment_id = ?";
            $notify_stmt = $conn->prepare($notify_sql);
            $notify_stmt->bind_param("i", $payment_id);
            $notify_stmt->execute();
            $payment_info = $notify_stmt->get_result()->fetch_assoc();
            
            // Create notification message based on status
            $message = "";
            $notification_type = "payment_status";
            
            switch($new_status) {
                case 'accepted':
                    $message = "Your payment of ₱" . number_format($payment_info['bid_amount'], 2) . 
                             " for {$payment_info['fish_name']} has been accepted.";
                    break;
                case 'denied':
                    $message = "Your payment of ₱" . number_format($payment_info['bid_amount'], 2) . 
                             " for {$payment_info['fish_name']} has been denied.";
                    break;
                case 'pending':
                    $message = "Your payment of ₱" . number_format($payment_info['bid_amount'], 2) . 
                             " for {$payment_info['fish_name']} is under review.";
                    break;
            }
            
            // Insert into payment_notifications table
            $insert_payment_notif_sql = "INSERT INTO payment_notifications (
                payment_id,
                auctions_id,
                user_id,
                bid_amount,
                message,
                created_at,
                is_read,
                notification_type
            ) VALUES (?, ?, ?, ?, ?, NOW(), 0, ?)";
            
            $payment_notif_stmt = $conn->prepare($insert_payment_notif_sql);
            $payment_notif_stmt->bind_param("iiidss", 
                $payment_id,
                $payment_info['auctions_id'],
                $payment_info['user_id'],
                $payment_info['bid_amount'],
                $message,
                $notification_type
            );
            
            if($payment_notif_stmt->execute()) {
                $conn->commit();
                $_SESSION['success_message'] = "Payment status updated successfully";
            } else {
                throw new Exception("Failed to create payment notification");
            }
            
            header("Location: payment.php");
            exit();
            
        } else {
            throw new Exception("Failed to update payment status");
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
        header("Location: payment.php");
        exit();
    }
}

// Show success/error messages
if(isset($_GET['success'])) {
    echo "<script>alert('Payment status updated successfully!');</script>";
}
if(isset($_GET['error'])) {
    echo "<script>alert('Error updating payment status: " . htmlspecialchars($_GET['error']) . "');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bid Payments List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .pending {
            color: orange;
        }

        .accepted {
            color: green;
        }

        .denied {
            color: red;
        }

        .status-select {
            padding: 5px;
        }

        .delivery-method {
            font-size: 14px;
            color: #333;
        }

        .proof-image {
            max-width: 100px;
            cursor: pointer;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            z-index: 1000;
        }

        .modal-content {
            max-width: 80%;
            max-height: 80%;
            margin: auto;
            display: block;
            position: relative;
            top: 50%;
            transform: translateY(-50%);
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <?php include 'navbar.php'; ?>
        <div class="container">
            <h2>Bid Payments List</h2>
            <h2>Delivery</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Fish Name</th>
                        <th>Proof of Payment</th>
                        <th>Bid Amount</th>
                        <th>Delivery Method</th>
                        <th>Delivery Fee</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result_delivery->num_rows > 0): ?>
                        <?php while($row = $result_delivery->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['fish_name']); ?></td>
                                <td>
                                    <img src="payment_proofs/<?php echo htmlspecialchars($row['proof_of_payment']); ?>" 
                                         class="proof-image"
                                         onclick="showImage(this.src)"
                                         alt="Proof of Payment">
                                </td>
                                <td>₱<?php echo number_format($row['bid_amount'], 2); ?></td>
                                <td class="delivery-method"><?php echo ucfirst($row['delivery_method']); ?></td>
                                <td>₱<?php echo number_format($row['delivery_fee'], 2); ?></td>
                                <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                                <td class="<?php echo strtolower($row['status']); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="payment_id" value="<?php echo $row['payment_id']; ?>">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="accepted" <?php echo $row['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                            <option value="denied" <?php echo $row['status'] == 'denied' ? 'selected' : ''; ?>>Denied</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">No delivery payments found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <h2>Pickup</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Fish Name</th>
                        <th>Proof of Payment</th>
                        <th>Bid Amount</th>
                        <th>Delivery Method</th>
                        <th>Delivery Fee</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result_pickup->num_rows > 0): ?>
                        <?php while($row = $result_pickup->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['fish_name']); ?></td>
                                <td>
                                    <img src="payment_proofs/<?php echo htmlspecialchars($row['proof_of_payment']); ?>" 
                                         class="proof-image"
                                         onclick="showImage(this.src)"
                                         alt="Proof of Payment">
                                </td>
                                <td>₱<?php echo number_format($row['bid_amount'], 2); ?></td>
                                <td class="delivery-method"><?php echo ucfirst($row['delivery_method']); ?></td>
                                <td>₱<?php echo number_format($row['delivery_fee'], 2); ?></td>
                                <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                                <td class="<?php echo strtolower($row['status']); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="payment_id" value="<?php echo $row['payment_id']; ?>">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="accepted" <?php echo $row['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                            <option value="denied" <?php echo $row['status'] == 'denied' ? 'selected' : ''; ?>>Denied</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">No pickup payments found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal" onclick="this.style.display='none'">
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        function showImage(src) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = "block";
            modalImg.src = src;
        }

        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                if(confirm('Are you sure you want to update this payment status?')) {
                    // Submit the form and let PHP handle the redirect
                    this.form.submit();
                } else {
                    // Reset to previous value if cancelled
                    this.value = this.getAttribute('data-previous');
                }
            });
            
            // Store the current value for cancellation
            select.setAttribute('data-previous', select.value);
        });

        // Remove the debug print
        <?php if(isset($_GET['success']) || isset($_GET['error'])): ?>
        // Clear URL parameters after showing message
        window.history.replaceState({}, document.title, window.location.pathname);
        <?php endif; ?>

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('imageModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>

</html>
