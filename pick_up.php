<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickup Orders List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .pending {
            color: orange;
        }
        .accepted {
            color: green;
        }
        .denied {
            color: red;
        }
        .status-select {
            padding: 5px;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.html'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <?php include 'navbar.php'; ?>
        <div class="container">
            <h2>Pickup Orders List</h2>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Proof of Payment</th>
                        <th>Bid Title</th>
                        <th>Bid Amount</th>
                        <th>Pickup Date</th>
                        <th>Pickup Time</th>
                        <th>Pickup Place</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Mercy Flojemon</td>
                        <td><a href="#">Proof2.png</a></td>
                        <td>Flowerhorn</td>
                        <td>₱5000</td>
                        <td>2024-06-15</td>
                        <td>10:00 AM</td>
                        <td>Home</td>
                        <td class="status pending">Pending</td>
                        <td>
                            <select class="status-select" onchange="changeStatus(this)">
                                <option value="pending">Pending</option>
                                <option value="accepted">Accepted</option>
                                <option value="denied">Denied</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Justine Gadiane</td>
                        <td><a href="#">Proof3.jpg</a></td>
                        <td>Guppy</td>
                        <td>₱7000</td>
                        <td>2024-06-20</td>
                        <td>2:00 PM</td>
                        <td>123 Art Gallery</td>
                        <td class="status accepted">Accepted</td>
                        <td>
                            <select class="status-select" onchange="changeStatus(this)">
                                <option value="pending">Pending</option>
                                <option value="accepted">Accepted</option>
                                <option value="denied">Denied</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function changeStatus(select) {
            const status = select.value;
            const row = select.closest('tr');
            const statusCell = row.querySelector('.status');

            if (status === 'pending') {
                statusCell.textContent = 'Pending';
                statusCell.className = 'status pending';
            } else if (status === 'accepted') {
                statusCell.textContent = 'Accepted';
                statusCell.className = 'status accepted';
            } else if (status === 'denied') {
                statusCell.textContent = 'Denied';
                statusCell.className = 'status denied';
            }
        }
    </script>

</body>
</html>
