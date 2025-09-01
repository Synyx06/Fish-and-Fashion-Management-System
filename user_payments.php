<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please log in to continue";
    header("Location: login.php");
    exit();
}

// Fetch user's payment history
$user_id = $_SESSION['user_id'];
$sql = "SELECT bp.*, a.fish_name, a.picture,
        CASE 
            WHEN bp.delivery_method = 'delivery' THEN bp.bid_amount + COALESCE(bp.delivery_fee, 200)
            ELSE bp.bid_amount 
        END as total_amount
        FROM bid_payment bp
        JOIN auctions a ON bp.auctions_id = a.auctions_id
        WHERE bp.user_id = ?
        ORDER BY bp.payment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payment History</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .payment-card {
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .payment-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        .status-pending { color: orange; }
        .status-accepted { color: green; }
        .status-denied { color: red; }
        .proof-image {
            max-width: 200px;
            cursor: pointer;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <?php include 'user_navbar.php'; ?>
        
        <div class="container mt-4">
            <h2 class="mb-4">My Payment History</h2>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="row">
                    <?php while($payment = $result->fetch_assoc()): ?>
                        <div class="col-12">
                            <div class="card payment-card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <img src="images/<?php echo htmlspecialchars($payment['picture']); ?>" 
                                                 class="payment-image" 
                                                 alt="<?php echo htmlspecialchars($payment['fish_name']); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="card-title"><?php echo htmlspecialchars($payment['fish_name']); ?></h5>
                                            <p class="card-text">
                                                <strong>Bid Amount:</strong> ₱<?php echo number_format($payment['bid_amount'], 2); ?><br>
                                                <?php if($payment['delivery_method'] === 'delivery'): ?>
                                                    <strong>Delivery Fee:</strong> ₱<?php echo number_format($payment['delivery_fee'] ?? 200, 2); ?><br>
                                                    <strong>Total Amount:</strong> ₱<?php echo number_format($payment['total_amount'], 2); ?><br>
                                                    <strong>Delivery Address:</strong> <?php echo htmlspecialchars($payment['delivery_address']); ?><br>
                                                <?php else: ?>
                                                    <strong>Total Amount:</strong> ₱<?php echo number_format($payment['bid_amount'], 2); ?><br>
                                                <?php endif; ?>
                                                <strong>Payment Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($payment['payment_date'])); ?><br>
                                                <strong>Delivery Method:</strong> <?php echo ucfirst($payment['delivery_method']); ?><br>
                                                <strong>Status:</strong> 
                                                <span class="status-<?php echo strtolower($payment['status']); ?>">
                                                    <?php echo ucfirst($payment['status']); ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><strong>Proof of Payment:</strong></p>
                                            <img src="payment_proofs/<?php echo htmlspecialchars($payment['proof_of_payment']); ?>" 
                                                 class="proof-image"
                                                 alt="Proof of Payment"
                                                 onclick="window.open(this.src)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    You haven't made any payments yet.
                </div>
            <?php endif; ?>
        </div>
        <?php include 'footer.php'; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script>
        // Check for success message in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            const receiptLink = urlParams.get('receipt_link');
            Swal.fire({
                title: 'Payment Successful!',
                text: 'Your payment has been processed successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        }
    </script>
</body>
</html> 