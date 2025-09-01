<?php
session_start();
include 'conn.php';

// Only process POST data if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tank_id']) && isset($_POST['award_name'])) {
    $tank_id = $_POST['tank_id'];
    $award_name = $_POST['award_name'];
    $showcase_id = $_POST['showcase_id'];
    
    // Check if tank already has an award in this showcase
    $check_query = "SELECT * FROM awards WHERE tank_id = ? AND showcase_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $tank_id, $showcase_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error'] = "This entry already has an award in this event!";
    } else {
        // Check if award is already given in this category for this showcase
        $check_award_query = "SELECT a.* FROM awards a 
                            JOIN cat c ON a.tank_id = c.tank_id 
                            WHERE a.showcase_id = ? AND c.category = ? AND a.award_name = ?";
        $stmt = $conn->prepare($check_award_query);
        $category = $_POST['category'];
        $stmt->bind_param("iss", $showcase_id, $category, $award_name);
        $stmt->execute();
        $award_result = $stmt->get_result();
        
        if ($award_result->num_rows > 0) {
            $_SESSION['error'] = "This award has already been given in this category!";
        } else {
            // Insert new award
            $insert_query = "INSERT INTO awards (showcase_id, tank_id, award_name) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("iis", $showcase_id, $tank_id, $award_name);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Award assigned successfully!";
            } else {
                $_SESSION['error'] = "Error assigning award: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Awards</title>
    <style>
        .awards-form {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .entries-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        
        .entries-table th,
        .entries-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        
        .entries-table th {
            background-color: #f8f9fc;
        }
        
        .awarded {
            background-color: #e8f5e9;
        }
        
        .award-badge {
            background-color: #4CAF50;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>

            <!-- Add Modal HTML -->
            <div class="modal fade" id="entriesModal" tabindex="-1" role="dialog" aria-labelledby="entriesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="entriesModalLabel">Event Entries</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="entriesTable"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="awards-form">
                <h2>Assign Awards</h2>
                
                <?php
                if (isset($_SESSION['success'])) {
                    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                    unset($_SESSION['success']);
                }
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
                    unset($_SESSION['error']);
                }
                ?>

                <form method="POST" id="awardForm">
                    <div class="form-group">
                        <label>Select Event:</label>
                        <select name="showcase_id" id="showcase_id" class="form-control" required>
                            <option value="">Select Event</option>
                            <?php
                            $showcase_query = "SELECT showcase_id, title FROM showcase ORDER BY date DESC";
                            $showcase_result = $conn->query($showcase_query);
                            while ($row = $showcase_result->fetch_assoc()) {
                                echo "<option value='{$row['showcase_id']}'>{$row['title']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Select Category:</label>
                        <select name="category" id="category" class="form-control" required disabled>
                            <option value="">Select Category</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Select Entry:</label>
                        <select name="tank_id" id="tank_id" class="form-control" required disabled>
                            <option value="">Select Entry</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Select Award:</label>
                        <select name="award_name" id="award_name" class="form-control" required disabled>
                            <option value="">Select Award</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Assign Award</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function loadCategories() {
        console.log("loadCategories called"); // Debug log
        const showcase_id = document.getElementById('showcase_id').value;
        const categorySelect = document.getElementById('category');
        const tankSelect = document.getElementById('tank_id');
        const awardSelect = document.getElementById('award_name');
        
        if (!showcase_id) {
            categorySelect.disabled = true;
            tankSelect.disabled = true;
            awardSelect.disabled = true;
            return;
        }

        // Load categories for the selected showcase
        $.ajax({
            url: 'get_showcase_categories.php',
            type: 'GET',
            data: { showcase_id: showcase_id },
            dataType: 'json', // Specify expected data type
            success: function(data) {
                console.log("Categories loaded:", data); // Debug log
                categorySelect.innerHTML = '<option value="">Select Category</option>';
                data.forEach(cat => {
                    categorySelect.innerHTML += `<option value="${cat.category}">${cat.category}</option>`;
                });
                categorySelect.disabled = false;
                tankSelect.disabled = true;
                awardSelect.disabled = true;
                
                // Load entries table and show modal
                loadEntriesTable();
            },
            error: function(xhr, status, error) {
                console.error('Error loading categories:', error);
                console.log(xhr.responseText); // Show server response
            }
        });
    }

    function loadEntries() {
        const category = document.getElementById('category').value;
        const showcase_id = document.getElementById('showcase_id').value;
        const tankSelect = document.getElementById('tank_id');
        const awardSelect = document.getElementById('award_name');
        
        if (!category || !showcase_id) {
            tankSelect.disabled = true;
            awardSelect.disabled = true;
            return;
        }

        // Load available entries
        $.ajax({
            url: 'get_entries.php',
            type: 'GET',
            data: { 
                category: category,
                showcase_id: showcase_id 
            },
            success: function(data) {
                tankSelect.innerHTML = '<option value="">Select Entry</option>';
                data.forEach(entry => {
                    tankSelect.innerHTML += `<option value="${entry.tank_id}">${entry.name}</option>`;
                });
                tankSelect.disabled = false;
                
                // Also load awards for this category
                loadAwards();
            },
            error: function(xhr, status, error) {
                console.error('Error loading entries:', error);
            }
        });
    }

    function loadAwards() {
        const category = document.getElementById('category').value;
        const awardSelect = document.getElementById('award_name');

        if (!category) {
            awardSelect.disabled = true;
            return;
        }

        // Load awards for category
        $.ajax({
            url: 'get_category_awards.php',
            type: 'GET',
            data: { category: category },
            success: function(data) {
                awardSelect.innerHTML = '<option value="">Select Award</option>';
                // Add default award options if no specific awards are set
                const defaultAwards = ['First Place', 'Second Place', 'Third Place'];
                defaultAwards.forEach(award => {
                    awardSelect.innerHTML += `<option value="${award}">${award}</option>`;
                });
                awardSelect.disabled = false;
            },
            error: function(xhr, status, error) {
                console.error('Error loading awards:', error);
            }
        });
    }

    function loadEntriesTable() {
        const showcase_id = document.getElementById('showcase_id').value;
        
        $.ajax({
            url: 'get_showcase_entries.php',
            type: 'GET',
            data: { showcase_id: showcase_id },
            success: function(data) {
                const tableDiv = document.getElementById('entriesTable');
                let html = `
                    <table class="entries-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Entry Name</th>
                                <th>Award Status</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                data.forEach(entry => {
                    const rowClass = entry.award_name ? 'awarded' : '';
                    const awardBadge = entry.award_name ? 
                        `<span class="award-badge">${entry.award_name}</span>` : 
                        'Not awarded';
                    
                    html += `
                        <tr class="${rowClass}">
                            <td>${entry.category}</td>
                            <td>${entry.name}</td>
                            <td>${awardBadge}</td>
                        </tr>
                    `;
                });
                
                html += '</tbody></table>';
                tableDiv.innerHTML = html;
                $('#entriesModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error loading entries table:', error);
            }
        });
    }

    // Initialize form
    document.addEventListener('DOMContentLoaded', function() {
        console.log("DOM Content Loaded"); // Debug log
        
        const showcaseSelect = document.getElementById('showcase_id');
        const categorySelect = document.getElementById('category');
        
        if (showcaseSelect) {
            console.log("Showcase select found"); // Debug log
            showcaseSelect.addEventListener('change', function(e) {
                console.log("Showcase changed to:", e.target.value); // Debug log
                loadCategories();
            });
        } else {
            console.error("Showcase select not found!");
        }
        
        if (categorySelect) {
            console.log("Category select found"); // Debug log
            categorySelect.addEventListener('change', function(e) {
                console.log("Category changed to:", e.target.value); // Debug log
                loadEntries();
            });
        } else {
            console.error("Category select not found!");
        }
    });
    </script>
</body>
</html> 