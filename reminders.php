    <?php
    session_start();
    include 'conn.php';

    // Check if user is logged in
    if (!isset($_SESSION['username'])) {
        header("Location: log_in.php");
        exit();
    }

    // Retrieve user_id from session
    $username = $_SESSION['username'];
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="bootstrap/bootstrap.css">
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="stylesheet" href="bootstrap-icons-1.11.2/font/bootstrap-icons.css">
        <link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
        <title>Reminders</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;

            }

            .cont {
                width: 100%;
                padding: 20px;
            }

            .reminder-container {
                background-color: #fff;
                border-radius: 10px;
                padding: 20px;
            }

            .reminder {
                background-color: #fff;
                border: 1px solid #ddd;
                border-radius: 5px;
                padding: 10px;
                margin-bottom: 10px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .reminder.completed {
                background-color: #f0f0f0;
                text-decoration: line-through;
            }

            .reminder input[type="checkbox"] {
                margin-right: 10px;
            }

            .modal {
                display: none;
                position: fixed;
                z-index: 1;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0, 0, 0, 0.4);
            }

            .modal-content {
                background-color: #fefefe;
                margin: 15% auto;
                padding: 20px;
                border: 1px solid #888;
                width: 50%;
                /* Adjust the width as needed */
                max-width: 500px;
                /* Set a maximum width if necessary */
            }

            /* Close button style */
            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
            }

            .close:hover,
            .close:focus {
                color: black;
                text-decoration: none;
                cursor: pointer;
            }

            /* Styles for the form */
            form label {
                display: block;
                margin-bottom: 10px;
            }

            form input[type="text"],
            form input[type="time"],
            form textarea {
                width: 100%;
                padding: 8px;
                margin-bottom: 10px;
                border: 1px solid #ccc;
                border-radius: 3px;
                box-sizing: border-box;
            }

            form input[type="submit"] {
                background-color: #4CAF50;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 3px;
                cursor: pointer;
            }

            form input[type="submit"]:hover {
                background-color: #45a049;
            }

            .completed label {
                text-decoration: line-through;
            }

            .reminder-container {
                max-width: 800px;
                margin: 50px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }

            .reminder-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .reminder-title {
                font-size: 18px;
            }

            .reminder-time {
                font-size: 12px;
                color: #666;
            }

            .reminder-message {
                color: #333;
            }

            .delete-btn {
                background-color: red;
                color: white;
                border: none;
                padding: 5px 10px;
                cursor: pointer;
                border-radius: 3px;
            }

            .delete-btn:hover {
                background-color: darkred;
            }
        </style>
    </head>

    <body>
        <?php include 'sidebar.html'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">

                <?php include 'navbar.php'; ?>

                <div class="cont">
                    <h2 class="text-center mb-4">Reminders</h2>
                    <div class="reminder-container">
                        <h3>Active Reminders</h3>
                        <div id="active-reminders">
                            <?php


                            // Fetch active reminders
                            $stmt = $conn->prepare("SELECT * FROM reminders WHERE completed = 0 AND category IN ('guppy', 'flowerhorn')");
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<div class='reminder' data-id='" . $row['id'] . "'>";
                                    echo "<input type='checkbox' class='complete-checkbox'>";
                                    echo "<strong class='reminder-title'>" . $row['category'] . "</strong>";
                                    echo "<span class='reminder-time'>" . $row['time'] . "</span>";
                                    echo "<span class='reminder-message'>" . $row['message'] . "</span>";
                                    echo "<button class='delete-btn'>Delete</button>";
                                    echo "</div>";
                                }
                            } else {
                                echo "<p>No active reminders found.</p>";
                            }
                            $stmt->close();
                            ?>
                        </div>
                        <h3>Completed Reminders</h3>
                        <div id="completed-reminders">
                            <?php
                            // Fetch completed reminders
                            $stmt = $conn->prepare("SELECT * FROM reminders WHERE completed = 1 AND category IN ('guppy', 'flowerhorn')");
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<div class='reminder completed' data-id='" . $row['id'] . "'>";
                                    echo "<input type='checkbox' class='complete-checkbox' checked>";
                                    echo "<strong class='reminder-title'>" . $row['category'] . "</strong>";
                                    echo "<span class='reminder-time'>" . $row['time'] . "</span>";
                                    echo "<span class='reminder-message'>" . $row['message'] . "</span>";
                                    echo "<button class='delete-btn'>Delete</button>";
                                    echo "</div>";
                                }
                            } else {
                                echo "<p>No completed reminders found.</p>";
                            }
                            $stmt->close();
                            $conn->close();
                            ?>
                            
                        </div>
                        <!-- Button to open the modal -->
                        <div class="d-flex justify-content-end">
                                <button class="btn btn-primary mt-3" id="openModalBtn">Add New Reminder</button>
                            </div>
                    </div>

                </div>
            </div>
        </div>


        


        <!-- The modal -->
        <div id="myModal" class="modal">

            <!-- Modal content -->
            <div class="modal-content">
                <div>
                <span class="close">&times;</span>
                </div>
                <form action="add_reminder.php" method="post">
                    <h3>Add New Reminder</h3>
                        <label for="category">Category:</label>
                        <input type="text" id="category" name="category" required>

                    <label for="time">Time:</label>
                    <input type="time" id="time" name="time" required>

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="3" required></textarea>

                    <input type="submit" value="Add Reminder">
                </form>
            </div>

        </div>

        

        <script>
            // Get the modal
            var modal = document.getElementById("myModal");

            // Get the button that opens the modal
            var btn = document.getElementById("openModalBtn");

            // Get the <span> element that closes the modal
            var span = document.getElementsByClassName("close")[0];

            // When the user clicks the button, open the modal
            btn.onclick = function() {
                modal.style.display = "block";
            }

            // When the user clicks on <span> (x), close the modal
            span.onclick = function() {
                modal.style.display = "none";
            }

            // When the user clicks anywhere outside of the modal, close it
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }

            // Add event listener to checkboxes
            document.addEventListener('change', function(event) {
                if (event.target.matches('.complete-checkbox')) {
                    var checkbox = event.target;
                    var reminderDiv = checkbox.closest('.reminder');
                    var reminderId = reminderDiv.getAttribute('data-id');
                    var completed = checkbox.checked ? 1 : 0;

                    // Send AJAX request to update completed status in the database
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', 'update_reminder.php', true);
                    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === XMLHttpRequest.DONE) {
                            if (xhr.status === 200) {
                                // Successfully updated
                                console.log('Reminder status updated.');
                                if (completed) {
                                    reminderDiv.classList.add('completed');
                                    document.getElementById('completed-reminders').appendChild(reminderDiv);
                                } else {
                                    reminderDiv.classList.remove('completed');
                                    document.getElementById('active-reminders').appendChild(reminderDiv);
                                }
                            } else {
                                // Error updating
                                console.error('Failed to update reminder status.');
                            }
                        }
                    };
                    xhr.send('id=' + reminderId + '&completed=' + completed);
                }
            });

            // Add event listener to delete buttons
            document.addEventListener('click', function(event) {
                if (event.target.matches('.delete-btn')) {
                    var button = event.target;
                    var reminderDiv = button.closest('.reminder');
                    var reminderId = reminderDiv.getAttribute('data-id');

                    // Send AJAX request to delete the reminder from the database
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', 'delete_reminder.php', true);
                    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === XMLHttpRequest.DONE) {
                            if (xhr.status === 200) {
                                // Successfully deleted
                                console.log('Reminder deleted.');
                                reminderDiv.remove();
                            } else {
                                // Error deleting
                                console.error('Failed to delete reminder.');
                            }
                        }
                    };
                    xhr.send('id=' + reminderId);
                }
            });
        </script>
    </body>

    </html>