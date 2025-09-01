<?php
include 'conn.php';
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve username from session
$username = $_SESSION['username'];



// Get all auctions with their highest bids
$sql = "SELECT a.*, 
        COALESCE(MAX(b.bid_amount), a.starting_price) as current_price,
        (SELECT bid_amount 
         FROM bids 
         WHERE user_id = ? AND auctions_id = a.auctions_id 
         ORDER BY bid_amount DESC 
         LIMIT 1) as user_bid,
        CASE 
            WHEN end_date <= NOW() OR status = 'ended' THEN 1 
            ELSE 0 
        END as is_ended
        FROM auctions a
        LEFT JOIN bids b ON a.auctions_id = b.auctions_id
        GROUP BY a.auctions_id
        ORDER BY a.end_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>View Auctions</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .auction-card {
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .auction-card:hover {
            transform: translateY(-5px);
        }

        .auction-image {
            height: 200px;
            object-fit: cover;
        }

        .ended {
            opacity: 0.7;
        }

        .user-bid {
            background-color: #e8f5e9;
            padding: 5px;
            border-radius: 4px;
        }

        .highest-bid {
            color: #2e7d32;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'user_navbar.php'; ?>
            <div class="container mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Available Auctions</h2>
                </div>

                <div class="row">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($auction = $result->fetch_assoc()):
                            $end_date = new DateTime($auction['end_date'], new DateTimeZone('Asia/Manila'));
                            $current_date = new DateTime('now', new DateTimeZone('Asia/Manila'));
                            $is_ended = $current_date > $end_date || $auction['is_ended'] == 1;
                        ?>
                            <div class="col-md-4 mb-4">
                                <div class="card auction-card <?php echo $is_ended ? 'ended' : ''; ?>"
                                    data-auction-id="<?php echo $auction['auctions_id']; ?>">
                                    <img src="images/<?php echo $auction['picture']; ?>" class="card-img-top auction-image" alt="<?php echo $auction['fish_name']; ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $auction['fish_name']; ?></h5>
                                        <p class="card-text"><?php echo $auction['description']; ?></p>

                                        <div class="mb-2">
                                            <strong>Starting Price:</strong>
                                            ₱<?php echo number_format($auction['starting_price'], 2); ?>
                                        </div>

                                        <div class="mb-2 highest-bid">
                                            <strong>Current Highest Bid:</strong>
                                            ₱<?php echo number_format($auction['current_price'], 2); ?>
                                        </div>

                                        <?php if ($auction['user_bid']): ?>
                                            <div class="mb-2 user-bid">
                                                <strong>Your Bid:</strong>
                                                ₱<?php echo number_format($auction['user_bid'], 2); ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="mb-2">
                                            <strong>End Date:</strong>
                                            <span data-end-date="<?php echo $auction['end_date']; ?>">
                                                <?php echo $auction['end_date']; ?>
                                            </span>
                                        </div>

                                        <?php if (!$is_ended): ?>
                                            <button onclick="placeBid(<?php echo $auction['auctions_id']; ?>, <?php echo $auction['current_price']; ?>)"
                                                class="btn btn-primary w-100">
                                                Place Bid
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-secondary w-100" disabled>
                                                Auction Ended
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                No auctions available at the moment.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php include 'footer.php'; ?>
    </div>


    <script>
        function placeBid(auctionId, currentPrice) {
            const minBid = currentPrice + 1;

            Swal.fire({
                title: 'Place Your Bid',
                input: 'number',
                inputLabel: `Minimum bid amount: ₱${minBid.toFixed(2)}`,
                inputValue: minBid,
                showCancelButton: true,
                inputValidator: (value) => {
                    if (!value || parseFloat(value) < minBid) {
                        return `Bid must be at least ₱${minBid.toFixed(2)}`;
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const bidAmount = parseFloat(result.value);
                    
                    // Add confirmation dialog
                    Swal.fire({
                        title: 'Confirm Bid',
                        text: `Are you sure you want to place a bid of ₱${bidAmount.toFixed(2)}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, place bid',
                        cancelButtonText: 'No, cancel'
                    }).then((confirmResult) => {
                        if (confirmResult.isConfirmed) {
                            fetch('place_bid.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: `auctions_id=${auctionId}&bid_amount=${bidAmount}`
                            })
                            .then(response => response.text())
                            .then(data => {
                                if (data === 'success') {
                                    Swal.fire('Success!', 'Your bid has been placed.', 'success');
                                    // Data will update automatically through the interval
                                } else {
                                    Swal.fire('Error', data, 'error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire('Error', 'Failed to place bid. Please try again.', 'error');
                            });
                        }
                    });
                }
            });
        }

        function checkAuctionStatus() {
            const cards = document.querySelectorAll('.auction-card');
            const currentDate = new Date();

            cards.forEach(card => {
                const endDateText = card.querySelector('[data-end-date]').getAttribute('data-end-date');
                const endDate = new Date(endDateText);
                const bidButton = card.querySelector('.btn-primary');

                if (currentDate > endDate) {
                    card.classList.add('ended');
                    if (bidButton) {
                        bidButton.disabled = true;
                        bidButton.className = 'btn btn-secondary w-100';
                        bidButton.textContent = 'Auction Ended';
                    }

                    const auctionId = card.getAttribute('data-auction-id');
                    fetch('update_auction_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `auction_id=${auctionId}`
                    });
                }
            });
        }

        setInterval(checkAuctionStatus, 60000);
        checkAuctionStatus();

        function updateAuctionData() {
            fetch('get_auction_updates.php')
                .then(response => response.json())
                .then(auctions => {
                    auctions.forEach(auction => {
                        const card = document.querySelector(`.auction-card[data-auction-id="${auction.auctions_id}"]`);
                        if (card) {
                            // Update current price
                            const highestBidElement = card.querySelector('.highest-bid');
                            highestBidElement.innerHTML = `<strong>Current Highest Bid:</strong> ₱${parseFloat(auction.current_price).toFixed(2)}`;

                            // Update user bid if exists
                            const userBidContainer = card.querySelector('.user-bid');
                            if (auction.user_bid) {
                                if (!userBidContainer) {
                                    const newUserBid = document.createElement('div');
                                    newUserBid.className = 'mb-2 user-bid';
                                    newUserBid.innerHTML = `<strong>Your Bid:</strong> ₱${parseFloat(auction.user_bid).toFixed(2)}`;
                                    highestBidElement.after(newUserBid);
                                } else {
                                    userBidContainer.innerHTML = `<strong>Your Bid:</strong> ₱${parseFloat(auction.user_bid).toFixed(2)}`;
                                }
                            }

                            // Update ended status
                            if (auction.is_ended) {
                                card.classList.add('ended');
                                const bidButton = card.querySelector('.btn');
                                if (bidButton) {
                                    bidButton.disabled = true;
                                    bidButton.className = 'btn btn-secondary w-100';
                                    bidButton.textContent = 'Auction Ended';
                                }
                            }
                        }
                    });
                })
                .catch(error => console.error('Error updating auctions:', error));
        }

        // Update every 1 second
        setInterval(updateAuctionData, 1000);
    </script>

</body>

</html>
<?php $conn->close(); ?>