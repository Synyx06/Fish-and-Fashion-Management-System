<?php
session_start();
include 'conn.php';

// Debug line - remove in production
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please log in to continue";
    header("Location: log_in.php");
    exit();
}

// Initialize notification variable
$notification = null;

// Initialize the countdown variable
$seconds = 3; // Set the countdown duration

// Initialize the paymentExists variable
$paymentExists = false; // Default to false

// Fetch winner notification details
if (isset($_GET['winners_notif_id'])) {
    $winners_notif_id = intval($_GET['winners_notif_id']);
    $user_id = $_SESSION['user_id'];
    
    $sql = "SELECT wn.*, 
            a.fish_name, 
            a.picture,
            a.description,
            u.name as winner_name,
            u.phone_number
            FROM winners_notification wn
            JOIN auctions a ON wn.auction_id = a.auctions_id
            JOIN users u ON wn.user_id = u.user_id
            WHERE wn.winners_notif_id = ? 
            AND wn.user_id = ?
            AND wn.payment_status = 'pending'";
            
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ii", $winners_notif_id, $user_id);
    
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $notification = $result->fetch_assoc();
    
    if (!$notification) {
        $_SESSION['error_message'] = "Notification not found or payment already processed";
        header("Location: user_payments.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "No notification ID provided";
    header("Location: view_auctions.php");
    exit();
}

// Check if payment exists in payment_notifications
if (isset($_GET['winners_notif_id'])) {
    $winners_notif_id = intval($_GET['winners_notif_id']);
    
    // Query to check if payment exists
    $check_sql = "SELECT COUNT(*) as count 
                  FROM payment_notifications pn
                  JOIN bid_payment bp ON pn.payment_id = bp.payment_id
                  WHERE bp.auctions_id = (SELECT auction_id FROM winners_notification WHERE winners_notif_id = ?)
                  AND bp.user_id = ?";
    
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $winners_notif_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Debugging: Log the count of existing payments
    error_log("Payment check for user ID " . $_SESSION['user_id'] . " and winners_notif_id " . $winners_notif_id . ": " . $row['count']);
    
    // Set paymentExists based on the query result
    if ($row['count'] > 0) {
        $paymentExists = true;
    }
}

// Now you can use $paymentExists without warnings
if ($paymentExists) {
    // Notify admin about the existing payment
    $admin_email = "admin@gmail.com"; // Replace with the actual admin email
    $subject = "Payment Already Submitted Notification";
    $message = "User ID: " . $user_id . " has already submitted payment for auction ID: " . $notification['auction_id'];
    
    // Commenting out the mail function for local testing
    // mail($admin_email, $subject, $message);

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@10'></script>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css' rel='stylesheet'>
    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
    <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
    <script src='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js'></script>
    
    <!-- Payment Already Exists Modal -->
    <div class='modal fade' id='paymentExistsModal' tabindex='-1' role='dialog' aria-hidden='true'>
        <div class='modal-dialog modal-dialog-centered' role='document'>
            <div class='modal-content'>
                <div class='modal-header bg-warning text-white'>
                    <h5 class='modal-title'>
                        <i class='fas fa-exclamation-circle'></i> Payment Already Submitted
                    </h5>
                </div>
                <div class='modal-body text-center py-4'>
                    <i class='fas fa-file-invoice-dollar text-warning' style='font-size: 3rem; margin-bottom: 1rem;'></i>
                    <h4>Payment Already Processed</h4>
                    <p class='mb-0'>You have already submitted payment for this auction.</p>
                    <p>Redirecting to your payment history...</p>
                    <div class='mt-3'>
                        <div class='spinner-border text-warning' role='status'>
                            <span class='sr-only'>Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#paymentExistsModal').modal({
                backdrop: 'static',
                keyboard: false,
                show: true
            });
            
            // Start countdown
            let seconds = $seconds; // Set the countdown duration
            const countdownEl = document.querySelector('.modal-body p:last-of-type');
            const interval = setInterval(() => {
                seconds--;
                if (seconds > 0) {
                    countdownEl.textContent = `Redirecting in ${seconds} seconds...`;
                } else {
                    clearInterval(interval);
                    window.location.href = 'user_payments.php';
                }
            }, 1000);
        });
    </script>
    ";
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bid Payment</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container { 
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .fish-image {
            width: 100%;          /* Take full width of container */
            max-width: 400px;     /* Maximum width */
            height: auto;         /* Maintain aspect ratio */
            border-radius: 8px;   /* Rounded corners */
            margin-bottom: 20px;
            object-fit: contain;  /* Ensure image isn't stretched */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            display: block;       /* Center the image */
            margin-left: auto;
            margin-right: auto;
        }
        .payment-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        /* Add responsive image container */
        .image-container {
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .modal-header {
            border-radius: 0.3rem 0.3rem 0 0;
        }

        .modal-content {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .modal-body i.fa-check-circle {
            color: #28a745;
            animation: fadeInScale 0.5s ease-out;
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-footer .btn {
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-body h4 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .modal-body p {
            color: #6c757d;
        }

        .close:hover {
            opacity: 1;
        }

        /* Add loading spinner during redirect */
        .spinner-border {
            width: 1rem;
            height: 1rem;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'user_navbar.php'; ?>
            
            <div class="container">
                <h2 class="text-center mb-4">Auction Payment Details</h2>
                
                <?php if ($notification): ?>
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        // Debug: Print the image path
                        $imagePath = "images/" . $notification['picture'];
                        echo "<!-- Debug: Image path = " . $imagePath . " -->";
                        ?>
                        
                        <div class="image-container">
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                 alt="<?php echo htmlspecialchars($notification['fish_name']); ?>" 
                                 class="fish-image"
                                 onerror="this.onerror=null; this.src='images/default-fish.jpg';">
                        </div>
                        
                        <!-- Debug: Display image path -->
                        <p class="small text-muted">Image path: <?php echo htmlspecialchars($imagePath); ?></p>
                    </div>
                    <div class="col-md-6">
                        <div class="payment-details">
                            <h4><?php echo htmlspecialchars($notification['fish_name']); ?></h4>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars($notification['description']); ?></p>
                            <p><strong>Winning Bid Amount:</strong> ₱<?php echo number_format($notification['bid_amount'], 2); ?></p>
                            <p><strong>Winner:</strong> <?php echo htmlspecialchars($notification['winner_name']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($notification['phone_number']); ?></p>
                            
                            <!-- Payment Form -->
                            <form action="process_payment.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="winners_notif_id" value="<?php echo htmlspecialchars($winners_notif_id); ?>">
                                
                                <div class="form-group">
                                    <label for="delivery_method">Delivery Method:</label>
                                    <select class="form-control" id="delivery_method" name="delivery_method" required>
                                        <option value="pickup">Pickup</option>
                                        <option value="delivery">Delivery</option>
                                    </select>
                                </div>
                                
                                <div id="delivery_fee" style="display: none;" class="mb-2"></div>
                                <div id="total_amount" class="mb-2">
                                    <strong>Total Amount:</strong> ₱<?php echo number_format($notification['bid_amount'], 2); ?>
                                </div>
                                
                                <div class="form-group" id="address_group" style="display: none;">
                                    <label for="delivery_address">Delivery Address:</label>
                                    <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3"></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="proof_of_payment">Proof of Payment:</label>
                                    <input type="file" class="form-control-file" id="proof_of_payment" name="proof_of_payment" required accept="image/*">
                                    <small class="form-text text-muted">Please upload an image of your payment receipt</small>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Submit Payment</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        No payment information found. Please try again or contact support.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script>
        // Show/hide delivery address and update total amount
        document.getElementById('delivery_method').addEventListener('change', function() {
            const addressGroup = document.getElementById('address_group');
            const deliveryAddress = document.getElementById('delivery_address');
            const deliveryFeeDiv = document.getElementById('delivery_fee');
            const totalAmountDiv = document.getElementById('total_amount');
            const estimatedDeliveryDiv = document.getElementById('estimated_delivery');
            const bidAmount = <?php echo $notification['bid_amount']; ?>;
            
            if (this.value === 'delivery') {
                // Show address field and delivery details
                addressGroup.style.display = 'block';
                deliveryAddress.required = true;
                
                // Add delivery fee
                const deliveryFee = 200;
                const totalAmount = bidAmount + deliveryFee;
                
                // Calculate estimated delivery date (7 days from now)
                const deliveryDate = new Date();
                deliveryDate.setDate(deliveryDate.getDate() + 7);
                const formattedDate = deliveryDate.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                
                // Show delivery details
                deliveryFeeDiv.innerHTML = `<strong>Delivery Fee:</strong> ₱${deliveryFee.toFixed(2)}`;
                totalAmountDiv.innerHTML = `<strong>Total Amount:</strong> ₱${totalAmount.toFixed(2)}`;
                estimatedDeliveryDiv.innerHTML = `<strong>Estimated Delivery Date:</strong> ${formattedDate}`;
                
                // Make all delivery divs visible
                deliveryFeeDiv.style.display = 'block';
                totalAmountDiv.style.display = 'block';
                estimatedDeliveryDiv.style.display = 'block';
            } else {
                // Hide address field and delivery details
                addressGroup.style.display = 'none';
                deliveryAddress.required = false;
                
                // Hide delivery details
                deliveryFeeDiv.style.display = 'none';
                totalAmountDiv.style.display = 'none';
                estimatedDeliveryDiv.style.display = 'none';
                
                // Show only bid amount
                totalAmountDiv.innerHTML = `<strong>Total Amount:</strong> ₱${bidAmount.toFixed(2)}`;
                totalAmountDiv.style.display = 'block';
            }
        });
    </script>
</body>
</html>
