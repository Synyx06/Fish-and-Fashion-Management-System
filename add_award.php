<?php
include 'conn.php';

// Get parameters from URL
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$registration_id = isset($_GET['registration_id']) ? mysqli_real_escape_string($conn, $_GET['registration_id']) : '';
$event_id = isset($_GET['event_id']) ? mysqli_real_escape_string($conn, $_GET['event_id']) : '';

// Get participant's name from registration
$name_query = "SELECT name FROM registration WHERE registration_id = '$registration_id'";
$name_result = mysqli_query($conn, $name_query);
$name_row = mysqli_fetch_assoc($name_result);
$participant_name = $name_row['name'];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Select Awards</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">Select Awards</h2>
                    </div>
                    <div class="card-body">
                        <div class="category-display mb-4">
                            <h5>Category: <?php echo htmlspecialchars($category); ?></h5>
                            <h5>Participant: <?php echo htmlspecialchars($participant_name); ?></h5>
                        </div>
                        
                        <form id="awardSelectionForm">
                            <input type="hidden" name="registration_id" value="<?php echo htmlspecialchars($registration_id); ?>">
                            <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id); ?>">
                            <input type="hidden" name="winner_name" value="<?php echo htmlspecialchars($participant_name); ?>">
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            
                            <div class="form-group">
                                <label><strong>Available Awards:</strong></label>
                                <div class="award-checklist">
                                    <?php
                                    $query = "SELECT ca.award_id, ca.award_name FROM category_awards ca
                                              LEFT JOIN winners w ON ca.award_id = w.award_id 
                                              WHERE ca.category = '$category' 
                                              AND (w.award_id IS NULL OR w.award_id = '') 
                                              ORDER BY ca.award_name";
                                    $result = mysqli_query($conn, $query);
                                    
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<div class='custom-control custom-checkbox'>";
                                            echo "<input type='checkbox' class='custom-control-input' 
                                                      id='award_{$row['award_id']}' 
                                                      name='awards[]' 
                                                      value='{$row['award_id']}'>";
                                            echo "<label class='custom-control-label' 
                                                      for='award_{$row['award_id']}'>{$row['award_name']}</label>";
                                            echo "</div>";
                                        }
                                    } else {
                                        echo "<p class='text-muted'>No awards available for this category</p>";
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="form-group text-right">
                                <a href="up_events.php" class="btn btn-secondary mr-2">Back</a>
                                <button type="submit" class="btn btn-success">Save Selected Awards</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('awardSelectionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('save_winners.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if(data.includes('success')) {
                alert('Awards assigned successfully!');
                window.location.href = 'up_events.php';
            } else {
                alert('Error: ' + data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error assigning awards');
        });
    });
    </script>
</body>
</html> 