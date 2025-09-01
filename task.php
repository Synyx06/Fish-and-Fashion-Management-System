<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];
    $message = $_POST['message'];
    $time = $_POST['time'];
    $days = isset($_POST['days']) ? implode(',', $_POST['days']) : ''; // Convert selected days to a comma-separated string

    // Insert the task into the database
    $stmt = $conn->prepare("INSERT INTO tasks (category, message, time, days_of_week) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $category, $message, $time, $days);
    if ($stmt->execute()) {
        echo "Task added successfully!";
    } else {
        echo "Error adding task: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-control, .btn {
            border-radius: 4px;
        }
        .days-checkbox label {
            display: inline-block;
            margin-right: 10px;
        }
        .btn-primary {
            width: 100%;
            background-color: #007bff;
            border-color: #007bff;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Task</h2>
    <form action="" method="post">
        <div class="form-group">
            <label for="category">Category:</label>
            <select id="category" name="category" class="form-control" required>
                <option value="guppy">Guppy</option>
                <option value="flowerhorn">Flowerhorn</option>
            </select>
        </div>

        <div class="form-group">
            <label for="time">Specific Time:</label>
            <input type="time" id="time" name="time" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Days:</label>
            <div class="days-checkbox">
                <label><input type="checkbox" name="days[]" value="Monday" class="day-checkbox"> Monday</label>
                <label><input type="checkbox" name="days[]" value="Tuesday" class="day-checkbox"> Tuesday</label>
                <label><input type="checkbox" name="days[]" value="Wednesday" class="day-checkbox"> Wednesday</label>
                <label><input type="checkbox" name="days[]" value="Thursday" class="day-checkbox"> Thursday</label>
                <label><input type="checkbox" name="days[]" value="Friday" class="day-checkbox"> Friday</label>
                <label><input type="checkbox" name="days[]" value="Saturday" class="day-checkbox"> Saturday</label>
                <label><input type="checkbox" name="days[]" value="Sunday" class="day-checkbox"> Sunday</label>
                <label><input type="checkbox" name="days[]" value="Everyday" id="everyday-checkbox"> Everyday</label>
            </div>
        </div>

        <div class="form-group">
            <label for="message">Message:</label>
            <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Add Task</button>
    </form>
</div>

<script>
    // JavaScript to check/uncheck all days if 'Everyday' is checked
    const everydayCheckbox = document.getElementById('everyday-checkbox');
    const dayCheckboxes = document.querySelectorAll('.day-checkbox');

    everydayCheckbox.addEventListener('change', function() {
        dayCheckboxes.forEach(checkbox => {
            checkbox.checked = everydayCheckbox.checked && checkbox.value !== 'Everyday';
        });
    });
</script>

</body>
</html>
