
<?php
include 'conn.php';
session_start();
 ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">

    <title>Dashboard</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <script>
        let idleTime = 0;

        // Define the idle time limit in seconds (e.g., 5 minutes)
        const idleTimeLimit = 5000; // 1 minute

        function resetIdleTime() {
            idleTime = 0;
        }

        function incrementIdleTime() {
            idleTime++;

            if (idleTime >= idleTimeLimit) {
                // Display a modal for session timeout
                $('#sessionTimeoutModal').modal('show');
            }
        }

        function cancelLogout() {
            // Reset the idle time and close the modal
            resetIdleTime();
            $('#sessionTimeoutModal').modal('hide');
        }

        // Event listeners to reset idle time on user activity
        document.addEventListener('mousemove', resetIdleTime);
        document.addEventListener('keydown', resetIdleTime);

        // Increment idle time every second
        setInterval(incrementIdleTime, 1000);
    </script>
    <style>

    </style>
</head>

<body>
    <?php include 'user_sidebar.html'; ?>

        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">

                    <!-- Topbar Navbar -->
                    <?php include 'user_navbar.php'; ?>
                
                <div class="container" style="text-align:center;">
                    <h1>Welcome Admin to Fins & Fashion</h1>
                </div>

               
            </div>
            <?php include 'footer.php'; ?>
            <!-- End of Content Wrapper -->
        </div>
        
        <!-- Session Timeout Modal -->
        <div class="modal fade" id="sessionTimeoutModal" tabindex="-1" role="dialog" aria-labelledby="sessionTimeoutModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sessionTimeoutModalLabel">Session Timeout</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Your session is about to expire in <span id="countdown">30</span> seconds. Do you want to continue?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="cancelLogout()">Cancel</button>
                        <a href="user_logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>

       

        <!-- Bootstrap core JavaScript-->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="js/sb-admin-2.min.js"></script>

        <!-- Page level plugins -->
        <script src="vendor/chart.js/Chart.min.js"></script>

        <!-- Page level custom scripts -->
        <script src="js/demo/chart-area-demo.js"></script>
        <script src="js/demo/chart-pie-demo.js"></script>
        <script src="js/demo/chart-bar-demo.js"></script>


        <script>
            let countdownValue = 30; // Set the initial countdown value in seconds
            let countdownInterval;

            function startCountdown() {
                // Update the countdown every second
                countdownInterval = setInterval(function() {
                    document.getElementById('countdown').innerText = countdownValue;
                    countdownValue--;

                    if (countdownValue < 0) {
                        // Redirect to logout page after reaching countdown timeout
                        window.location.href = 'user_login.php';
                    }
                }, 1000);
            }

            function cancelLogout() {
                // Reset the countdown value and close the modal
                clearInterval(countdownInterval);
                countdownValue = 30;
                $('#sessionTimeoutModal').modal('hide');
            }

            // Call startCountdown when the modal is shown
            $('#sessionTimeoutModal').on('shown.bs.modal', function() {
                startCountdown();
            });

            // Call cancelLogout when the modal is hidden
            $('#sessionTimeoutModal').on('hidden.bs.modal', function() {
                cancelLogout();
            });
        </script>

</body>

</html>