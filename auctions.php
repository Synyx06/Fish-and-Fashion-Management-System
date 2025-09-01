    <?php
    // Database connection
    include 'conn.php';
    session_start();
    // Check if user is logged in
    if (!isset($_SESSION['username'])) {
        header("Location: log_in.php");
        exit();
    }

    // Retrieve username from session
    $username = $_SESSION['username'];

    // Handle delete request
    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];
        // Perform delete operation here
        $delete_sql = "DELETE FROM auctions WHERE auctions_id = $delete_id";
        if ($conn->query($delete_sql) === TRUE) {
            // Redirect to refresh the page
            header("Location: auctions.php");
            exit();
        } else {
            echo "Error deleting record: " . $conn->error;
            }
    }

    // Add this function to check and update auction status
    function updateAuctionStatus($conn) {
        $current_time = date('Y-m-d H:i:s');
        
        // Update status for ended auctions
        $update_sql = "UPDATE auctions 
                       SET status = 'ended' 
                       WHERE end_date <= ? 
                       AND (status = 'active' OR status IS NULL)";
        
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("s", $current_time);
        $stmt->execute();
        $stmt->close();
    }

    // Call this function at the beginning of your page
    updateAuctionStatus($conn);

    // Query to select auctions with the highest bid amount and total number of bids
    $sql = "SELECT auctions.*, 
                MAX(bids.bid_amount) AS highest_bid,
                COUNT(bids.bid_id) AS total_bids
            FROM auctions 
            LEFT JOIN bids ON auctions.auctions_id = bids.auctions_id 
            GROUP BY auctions.auctions_id
            ORDER BY auctions.start_date DESC"; // Order by start_date descending
    $result = $conn->query($sql);
    ?>

    <!DOCTYPE html>
    <html>

    <head>
    <meta charset="UTF-8">
    <link href="log.png" rel="icon">
    <link href="log.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <title>Auctions</title>
        <style>
            table {
                border-collapse: collapse;
                width: 95%;
            }

            th,
            td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }

            th {
                background-color: #f2f2f2;
            }

            /* Style for table header */
            th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: #495054;
                color: white;
            }

            /* Alternate row color */
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }

            /* Hover effect */
            tr:hover {
                background-color: #ddd;
            }

            /* Style for image */
            .auction-image {
                max-width: 100px;
                max-height: 100px;
            }

            #div1 {
                margin-left: 1%;
            }
        </style>
    </head>

    <body>
        <?php include 'sidebar.html'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <?php include 'navbar.php'; ?>

                <div>
                    <h2 class="text-center mb-2">Auctions</h2>
                    <a href="auction.php" style="color: white;"> <button class="btn btn-primary mb-3 mt-3 ">Add auction</button></a>
                    <div id="div1">
                        <table>
                            <tr>
                                <th>ID</th>
                                <th>Fish Name</th>
                                <th>Description</th>
                                <th>Starting Price</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Highest Bid</th>
                                <th>Total Bids</th>
                                <th>Picture</th>
                                <th>Action</th> <!-- New column for delete button -->
                            </tr>
                            <?php
                            if ($result->num_rows > 0) {
                                // Output data of each row
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr style='cursor: pointer;'>";
                                    echo "<td onclick=\"window.location.href='view_bids.php?id=" . $row["auctions_id"] . "';\">" . $row["auctions_id"] . "</td>";
                                    echo "<td onclick=\"window.location.href='view_bids.php?id=" . $row["auctions_id"] . "';\">" . $row["fish_name"] . "</td>";
                                    echo "<td onclick=\"window.location.href='view_bids.php?id=" . $row["auctions_id"] . "';\">" . $row["description"] . "</td>";
                                    echo "<td onclick=\"window.location.href='view_bids.php?id=" . $row["auctions_id"] . "';\">₱" . $row["starting_price"] . "</td>";
                                    echo "<td onclick=\"window.location.href='view_bids.php?id=" . $row["auctions_id"] . "';\">" . $row["start_date"] . "</td>";
                                    echo "<td onclick=\"window.location.href='view_bids.php?id=" . $row["auctions_id"] . "';\">" . $row["end_date"] . "</td>";
                                    echo "<td>₱" . ($row["highest_bid"] ?? "No bids") . "</td>";
                                    echo "<td>" . $row["total_bids"] . "</td>";
                                    echo "<td><img class='auction-image' src='images/" . $row["picture"] . "' alt='Auction Picture'></td>";
                                    echo "<td><a href='#' onclick='confirmDelete(" . $row['auctions_id'] . ")' class='btn btn-danger'>Delete</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='10'>No auctions found.</td></tr>";
                            }
                            ?>
                        </table>
                            
                    </div>
                </div>

                <script>
        // JavaScript code
        $(document).ready(function() {
            $('.delete-auction').on('click', function(e) {
                e.preventDefault();
                var auctionId = $(this).data('id');
                if (confirm("Are you sure you want to delete this auction?")) {
                    $.ajax({
                        type: 'GET',
                        url: 'auctions.php',
                        data: {
                            delete_id: auctionId
                        },
                        success: function(response) {
                            alert(response);
                            // Optionally, you can remove the row from the table
                            // $(this).closest('tr').remove();
                            location.reload(); // Reload the page to reflect changes
                        },
                        error: function(xhr, status, error) {
                            alert("Error deleting auction: " + xhr.responseText);
                        }
                    });
                }
            });
        });

        // Add this to your existing JavaScript
        function checkAuctionStatus() {
            const now = new Date();
            const endDate = new Date('<?php echo $auction['end_date']; ?>');
            
            if (now >= endDate) {
                // Update UI to show auction has ended
                document.querySelectorAll('.bid-button').forEach(button => {
                    button.disabled = true;
                    button.textContent = 'Bidding Closed';
                });
                
                // Update status in database
                fetch('update_auction_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'auction_id=<?php echo $auction['auctions_id']; ?>'
                });
            }
        }

        // Check status every minute
        setInterval(checkAuctionStatus, 60000);
        // Check immediately on page load
        checkAuctionStatus();
    </script>
    <script>
        function confirmDelete(auctionId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?delete_id=' + auctionId;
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