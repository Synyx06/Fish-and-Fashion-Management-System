<?php
// Start the session
session_start();

// Database connection
include 'conn.php';

// Get the auction ID from the URL parameter
$auctions_id = $_GET['id'];

// Query to get the auction end date and status
$auction_sql = "SELECT end_date, status, winner_notified FROM auctions WHERE auctions_id = ?";
$stmt = $conn->prepare($auction_sql);
$stmt->bind_param("i", $auctions_id);
$stmt->execute();
$auction_result = $stmt->get_result();
$auction = $auction_result->fetch_assoc();

// Convert dates to PHP DateTime objects with proper timezone
$end_date = new DateTime($auction['end_date'], new DateTimeZone('Asia/Manila'));
$current_date = new DateTime('now', new DateTimeZone('Asia/Manila'));

// Check if auction has ended
$is_auction_ended = ($current_date > $end_date) || ($auction['status'] === 'ended');
$winner_notified = $auction['winner_notified'] == 1;

// Add debug output
echo "<!-- Debug Info:
End Date: " . $end_date->format('Y-m-d H:i:s') . "
Current Date: " . $current_date->format('Y-m-d H:i:s') . "
Is Ended: " . ($is_auction_ended ? 'true' : 'false') . "
Status: " . $auction['status'] . "
Winner Notified: " . ($winner_notified ? 'true' : 'false') . "
-->";

// Get the user who logged in to view the bids
$user_id = ''; // Initialize user_id
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
}

// Insert into login_history table
if (!empty($user_id)) {
    $insert_sql = "INSERT INTO login_history (user_id, login_time) VALUES ('$user_id', NOW())";
    if ($conn->query($insert_sql) !== TRUE) {
        echo "Error: " . $conn->error;
    }
}

// Query to select the highest bid with name and phone number for the selected auction
$highest_bid_sql = "SELECT bids.*, users.name, users.phone_number 
                    FROM bids 
                    LEFT JOIN users ON bids.user_id = users.user_id 
                    WHERE bids.auctions_id = $auctions_id 
                    ORDER BY bids.bid_amount DESC LIMIT 1";
$highest_bid_result = $conn->query($highest_bid_sql);
$highest_bid = $highest_bid_result->fetch_assoc();

// Query to select all bids with name and phone number for the selected auction
$sql = "SELECT bids.*, users.name, users.phone_number 
        FROM bids 
        LEFT JOIN users ON bids.user_id = users.user_id 
        WHERE bids.auctions_id = $auctions_id
        ORDER BY bids.bid_date DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
        <link href="log.png" rel="icon">
        <link href="log.png" rel="apple-touch-icon">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>View Bids</title>

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="bootstrap/bootstrap.css">
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
        <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">

        <!-- Custom fonts for this template-->
        <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

        <!-- Custom styles for this template-->
        <link href="css/sb-admin-2.min.css" rel="stylesheet">

        <!-- Add SweetAlert2 CSS and JS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        .no-bids {
            text-align: center;
            font-style: italic;
            color: #999;
        }

        .highest-bid {
            background-color: #999;
            border-radius: 10px;
            font-weight: bold;
            color: black;
            width: 300px;
            padding: 20px;
            justify-content: center;
            align-items: center ;
        }

        .btn-success:disabled {
            background-color: #6c757d;
            border-color: #6c757d;
            cursor: not-allowed;
        }

        .btn-success.notified {
            background-color: #28a745;
            border-color: #28a745;
            opacity: 0.65;
        }
    </style>
</head>
<body>
<div class="container">
<a href="auctions.php" class="btn btn-primary">
    <i class="fa-solid fa-arrow-left"></i>
</a>
<h2>Bids for Auction ID: <?php echo $auctions_id; ?></h2>

<?php if ($highest_bid): ?>
<center>
<div class="highest-bid">
        <h3>Highest Bid</h3>
        <p><strong>Bid ID:</strong> <?php echo $highest_bid["bid_id"]; ?></p>
        <p><strong>Bid Amount:</strong> ₱<?php echo $highest_bid["bid_amount"]; ?></p>
        <p><strong>Bid Date:</strong> <?php echo $highest_bid["bid_date"]; ?></p>
        <p><strong>Name:</strong> <?php echo $highest_bid["name"]; ?></p>
        <p><strong>Phone Number:</strong> <?php echo $highest_bid["phone_number"]; ?></p>
        <button class="btn btn-success <?php echo $winner_notified ? 'notified' : ''; ?>" 
                onclick="sendWinnerNotification(<?php echo $auctions_id; ?>, <?php echo $highest_bid['user_id']; ?>)"
                <?php echo (!$is_auction_ended || $winner_notified) ? 'disabled' : ''; ?>>
            <?php echo $winner_notified ? 'Winner Notified' : 'Notify Winner'; ?>
        </button>
        <!-- Debug Info -->
        <div style="display:none">
            <p>End Date: <?php echo $end_date->format('Y-m-d H:i:s'); ?></p>
            <p>Current Date: <?php echo $current_date->format('Y-m-d H:i:s'); ?></p>
            <p>Is Auction Ended: <?php echo $is_auction_ended ? 'Yes' : 'No'; ?></p>
            <p>Winner Notified: <?php echo $winner_notified ? 'Yes' : 'No'; ?></p>
            <p>Auction Status: <?php echo $auction['status']; ?></p>
        </div>
    </div>
</center>
    <hr>
<?php endif; ?>

<?php if ($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Bid ID</th>
            <th>Bid Amount</th>
            <th>Bid Date</th>
            <th>Name</th>
            <th>Phone Number</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["bid_id"]; ?></td>
                <td>₱<?php echo $row["bid_amount"]; ?></td>
                <td><?php echo $row["bid_date"]; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $row["phone_number"]; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p class="no-bids">No bids found for this auction.</p>
<?php endif; ?>
</div>

<script>
function sendWinnerNotification(auctionId, userId) {
    // Use Swal.fire for confirmation
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to notify this user as the winner?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, notify!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('send_winner_notification.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `auction_id=${auctionId}&user_id=${userId}`
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === 'success') {
                    // Use Swal.fire for success notification
                    Swal.fire({
                        title: "Success!",
                        text: "Winner has been notified successfully!",
                        icon: "success"
                    }).then(() => {
                        location.reload(); // Refresh the page to update status
                    });
                } else {
                    // Use Swal.fire for error notification
                    Swal.fire({
                        title: "Success!",
                        text: data,
                        icon: "success"
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Use Swal.fire for fetch error notification
                Swal.fire({
                    title: "Error!",
                    text: "Failed to send notification. Please try again.",
                    icon: "error"
                });
            });
        }
    });
}
</script>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
