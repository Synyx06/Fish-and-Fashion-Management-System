<?php
session_start();

include 'conn.php';
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: log_in.php");
    exit();
}

// Retrieve user_id from session
$user_id = $_SESSION['username'];
// view_reminders.php

// Fetch reminders data
$data = file_get_contents('http://localhost/sample/fetch_reminders.php'); // Use the correct path to fetch_reminders.php

$reminders = json_decode($data, true); // Decode JSON data into an associative array

// Check if the decoding failed
if ($reminders === null) {
    echo "Error: Could not fetch reminders data.";
    exit;
}

// Display as HTML Table
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Reminders</title>
    
    <!-- CSS Dependencies -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <style>
        /* Custom Styles */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        .page-title {
            color: #4e73df;
            font-weight: 500;
            margin: 0;
        }

        .generate-btn {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .generate-btn:hover {
            background-color: #45a049;
        }

        .reminders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .reminders-table th {
            background-color: #f8f9fc;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #e3e6f0;
        }

        .reminders-table td {
            padding: 12px;
            border-bottom: 1px solid #e3e6f0;
            vertical-align: middle;
        }

        .status-completed {
            color: #1cc88a;
        }

        .status-pending {
            color: #f6c23e;
        }

        /* Add category-specific styling if needed */
        .category-guppy {
            color: #4e73df;
        }

        .category-flowerhorn {
            color: #1cc88a;
        }

        /* Add these styles to better distinguish completed tasks */
        .completed-row {
            background-color: #f8f9fc;
        }

        .status-completed {
            color: #1cc88a;
            font-weight: bold;
        }

        .status-pending {
            color: #f6c23e;
            font-weight: bold;
        }

        /* Add modal styles */
        .modal-content {
            background-color: #f8f9fc;
        }
        
        .modal-header {
            background-color: #4e73df;
            color: white;
        }
        
        .detail-label {
            font-weight: bold;
            color: #4e73df;
        }
        
        .task-row {
            cursor: pointer;
        }
        
        .task-row:hover {
            background-color: #f0f0f0;
        }

        .category-header {
            background-color: #4e73df;
            color: white;
            cursor: pointer;
        }

        .category-header:hover {
            background-color: #2e59d9;
        }

        .category-title {
            padding: 10px 15px;
            font-weight: bold;
        }

        .category-content.hidden {
            display: none;
        }

        .badge {
            margin-left: 10px;
            padding: 5px 10px;
            border-radius: 12px;
        }

        /* Update table headers for new column layout */
        .reminders-table th {
            background-color: #f8f9fc;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #e3e6f0;
        }

        .reminders-table td {
            padding: 8px 12px;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'navbar.php'; ?>
            
            <div class="container-fluid">
                <div class="header-section">
                    <h2 class="page-title">Task Reminders</h2>
                </div>

                <!-- Reminders Table -->
                <div class="table-responsive">
                    <table class="reminders-table">
                        <thead>
                            <tr>
                                <th>Tank ID</th>
                                <th>Task Name</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="reminders-tbody">
                            <!-- Data will be populated here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="taskDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tank Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for auto-refresh -->
    <script>
        function refreshReminders() {
            fetch('fetch_reminders.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const tbody = document.getElementById('reminders-tbody');
                        tbody.innerHTML = '';

                        // Group reminders by category
                        const groupedReminders = {};
                        data.data.forEach(reminder => {
                            if (!groupedReminders[reminder.tank_category]) {
                                groupedReminders[reminder.tank_category] = [];
                            }
                            groupedReminders[reminder.tank_category].push(reminder);
                        });

                        // Create rows for each category
                        for (const category in groupedReminders) {
                            // Add category header
                            tbody.innerHTML += `
                                <tr class="category-header">
                                    <td colspan="6" class="category-title">
                                        <i class="fas fa-angle-down"></i> ${escapeHtml(category)}
                                        <span class="badge badge-primary">${groupedReminders[category].length}</span>
                                    </td>
                                </tr>
                            `;

                            // Add tasks for this category
                            groupedReminders[category].forEach(reminder => {
                                const isCompleted = Boolean(reminder.completed);
                                const row = `
                                    <tr class="category-content ${isCompleted ? 'completed-row' : ''}" 
                                        data-category="${escapeHtml(category)}"
                                        onclick="showTaskDetails('${reminder.tank_id}')">
                                        <td>${escapeHtml(reminder.tank_id)}</td>
                                        <td>${escapeHtml(reminder.task_name)}</td>
                                        <td>${escapeHtml(reminder.due_date)}</td>
                                        <td class="${isCompleted ? 'status-completed' : 'status-pending'}">
                                            ${isCompleted ? 'Completed' : 'Pending'}
                                        </td>
                                        <td>
                                            ${!isCompleted ? `
                                                <form action="complete_task.php" method="post" style="display: inline;"
                                                      onclick="event.stopPropagation();">
                                                    <input type="hidden" name="task_id" value="${reminder.task_id}">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            ` : '<i class="fas fa-check-circle text-success"></i>'}
                                        </td>
                                    </tr>
                                `;
                                tbody.innerHTML += row;
                            });
                        }

                        // Add click handlers for category headers
                        document.querySelectorAll('.category-header').forEach(header => {
                            header.addEventListener('click', function() {
                                const category = this.nextElementSibling.dataset.category;
                                const contents = document.querySelectorAll(`.category-content[data-category="${category}"]`);
                                contents.forEach(content => {
                                    content.classList.toggle('hidden');
                                });
                                this.querySelector('i').classList.toggle('fa-angle-down');
                                this.querySelector('i').classList.toggle('fa-angle-right');
                            });
                        });
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function showTaskDetails(tankId) {
            fetch(`get_category_details.php?tank_id=${tankId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const details = data.data;
                        document.getElementById('modalContent').innerHTML = `
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-12">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="30%">Tank ID</th>
                                                <td>${escapeHtml(details.tank_id)}</td>
                                            </tr>
                                            <tr>
                                                <th>Tank Category</th>
                                                <td>${escapeHtml(details.tank_category)}</td>
                                            </tr>
                                            <tr>
                                                <th>Tank Size</th>
                                                <td>${escapeHtml(details.tank_size)}</td>
                                            </tr>
                                            <tr>
                                                <th>Owner Name</th>
                                                <td>${escapeHtml(details.name)}</td>
                                            </tr>
                                            <tr>
                                                <th>Phone Number</th>
                                                <td>${escapeHtml(details.phone_number)}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#taskDetailModal').modal('show');
                    } else {
                        alert('Error loading details: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading details');
                });
        }

        function escapeHtml(str) {
            if (str === null || str === undefined) return 'N/A';
            return String(str)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Initialize
        $(document).ready(function() {
            refreshReminders();
        });
    </script>
</body>
</html>
