<?php 
session_start();

if (isset($_POST['delete']) && isset($_POST['file_id']) && isset($_POST['file_name'])) {
    include 'conn.php';
    
    $file_id = $_POST['file_id'];
    $file_name = $_POST['file_name'];
    $file_path = "uploads/" . $file_name;
    
    // Delete file from database
    $delete_query = "DELETE FROM pdf_files WHERE file_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $file_id);
    
    if ($stmt->execute()) {
        // Delete file from uploads directory
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        echo "<script>alert('File deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting file');</script>";
    }
    
    $stmt->close();
    $conn->close();
    
    // Redirect to refresh the page
    echo "<script>window.location.href = window.location.href;</script>";
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link href="logos.png" rel="icon">
    <link href="logos.png" rel="apple-touch-icon">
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
    <title>Admin - Uploaded PDF Files</title>
    <style>
        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table-wrapper {
            margin-top: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete:hover {
            background-color: #d32f2f;
        }

        .pdf-link {
            color: #4e73df;
            text-decoration: none;
            cursor: pointer;
        }

        .pdf-link:hover {
            text-decoration: underline;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 90%;
            max-width: 900px;
            position: relative;
            border-radius: 8px;
            padding-top: 40px;
        }

        .pdf-container {
            width: 100%;
            height: calc(100vh - 200px);
            min-height: 500px;
            margin-top: 20px;
        }

        .pdf-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .close {
            position: absolute;
            right: 15px;
            top: 10px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            z-index: 1000;
            padding: 5px;
            width: 30px;
            height: 30px;
            text-align: center;
            line-height: 1;
            background: transparent;
            border: none;
        }

        .close:hover {
            color: #000;
            text-decoration: none;
        }

        .pdf-link {
            color: #4e73df;
            cursor: pointer;
            text-decoration: none;
        }

        .pdf-link:hover {
            text-decoration: underline;
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var rows = document.querySelectorAll("tr.clickable-row");
            rows.forEach(function(row) {
                row.addEventListener("click", function() {
                    var link = this.dataset.href;
                    if (link) {
                        window.open(link, '_blank');
                    }
                });
            });
        });
    </script>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <!-- Topbar -->
            <?php include 'navbar.php'; ?>
            <div class="container">
                <h2 class="text-center mb-2">Event Files</h2>
                
                <!-- Events Section -->
                <div class="table-wrapper">
                    <table>
                        <tr>
                            <th>Event Title</th>
                            <th>Event Date</th>
                            <th>PDF File</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        include 'conn.php';

                        $event_query = "SELECT s.showcase_id, s.title as event_title, s.date as event_date, 
                                               p.file_id, p.file_name, p.title as pdf_title 
                                        FROM showcase s 
                                        LEFT JOIN pdf_files p ON s.showcase_id = p.showcase_id 
                                        ORDER BY s.date DESC";
                        $event_result = $conn->query($event_query);

                        if ($event_result && $event_result->num_rows > 0) {
                            while ($event = $event_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($event["event_title"]) . "</td>";
                                echo "<td>" . date('F d, Y', strtotime($event["event_date"])) . "</td>";
                                echo "<td>";
                                
                                // Direct check for PDF file
                                if ($event["file_name"]) {
                                    $file_path = "uploads/" . $event["file_name"];
                                    echo "<a href='javascript:void(0)' class='pdf-link' onclick='openPdfModal(\"$file_path\")'>". 
                                         htmlspecialchars($event["pdf_title"]) . "</a>";
                                    
                                    // Add debug info
                                    echo "<!-- Debug: File path = $file_path -->";
                                } else {
                                    echo "No PDF attached";
                                }
                                
                                echo "</td>";
                                echo "<td>";
                                if ($event["file_id"]) {
                                    echo "<form method='POST' onSubmit='return confirm(\"Are you sure you want to delete this file?\");'>
                                            <input type='hidden' name='file_id' value='" . $event['file_id'] . "'>
                                            <input type='hidden' name='file_name' value='" . $event['file_name'] . "'>
                                            <button type='submit' name='delete' class='btn-delete'>
                                                <i class='fas fa-trash'></i> Delete
                                            </button>
                                        </form>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No events found</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Modal -->
    <div id="pdfModal" class="modal">
        <div class="modal-content">
            <button type="button" class="close" onclick="closeModal()">&times;</button>
            <div class="pdf-container">
                <iframe id="pdfViewer" width="100%" height="600px" frameborder="0"></iframe>
            </div>
        </div>
    </div>

    <script>
        // Get modal elements
        const modal = document.getElementById('pdfModal');
        const pdfViewer = document.getElementById('pdfViewer');
        const closeBtn = document.querySelector('.close');

        function openPdfModal(pdfUrl) {
            console.log('Opening PDF:', pdfUrl); // Debug line
            
            // Set iframe source
            pdfViewer.src = pdfUrl;
            
            // Show modal
            modal.style.display = 'block';
            
            // Prevent body scrolling when modal is open
            document.body.style.overflow = 'hidden';
        }

        // Close button click event
        closeBtn.onclick = function() {
            closeModal();
        }

        // Click outside modal to close
        window.onclick = function(event) {
            if (event.target === modal) {
                closeModal();
            }
        }

        // Escape key to close
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        function closeModal() {
            const modal = document.getElementById('pdfModal');
            modal.style.display = 'none';
            document.getElementById('pdfViewer').src = '';
            document.body.style.overflow = 'auto';
        }

        // Add error handling for iframe
        pdfViewer.onerror = function() {
            console.error('Error loading PDF');
            alert('Error loading PDF file. Please check if the file exists.');
            closeModal();
        };

        // Debug function to check if PDF exists
        function checkPdfExists(url) {
            fetch(url)
                .then(response => {
                    console.log('PDF Response:', response.status);
                    if (!response.ok) {
                        throw new Error('PDF not found');
                    }
                })
                .catch(error => {
                    console.error('Error checking PDF:', error);
                });
        }
    </script>
</body>

</html>
