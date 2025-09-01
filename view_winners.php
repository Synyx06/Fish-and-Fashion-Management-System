<?php
session_start();
include 'conn.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Winners Announcements</title>
    <style>
        .winners-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .showcase-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        
        .showcase-title {
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .showcase-date {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .pdf-button {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .pdf-button:hover {
            background-color: #45a049;
        }
        
        .no-winners {
            text-align: center;
            color: #666;
            padding: 20px;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>

            <div class="winners-container">
                <h2>Winners Announcements</h2>
                
                <?php
                // Fetch all showcases with their winners PDFs, ordered by date (most recent first)
                $query = "SELECT s.showcase_id, s.title, s.date, w.pdf_file 
                         FROM showcase s 
                         LEFT JOIN winners w ON s.showcase_id = w.showcase_id 
                         ORDER BY s.date DESC";
                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="showcase-card">';
                        echo '<h3 class="showcase-title">' . htmlspecialchars($row['title']) . '</h3>';
                        echo '<div class="showcase-date">Date: ' . date('F d, Y', strtotime($row['date'])) . '</div>';
                        
                        if ($row['pdf_file']) {
                            echo '<a href="uploads/winners/' . htmlspecialchars($row['pdf_file']) . '" 
                                    class="pdf-button" target="_blank">
                                    View Winners List
                                 </a>';
                        } else {
                            echo '<p>Winners list not yet available</p>';
                        }
                        
                        echo '</div>';
                    }
                } else {
                    echo '<div class="no-winners">No announcements available yet.</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?> 