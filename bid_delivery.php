<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Orders List</title>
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
        .delivered {
            color: green;
        }
        .shipped {
            color: blue;
        }
        .canceled {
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
            <h2>Delivery Orders List</h2>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Proof of Payment</th>
                        <th>Bid Title</th>
                        <th>Bid Amount</th>
                        <th>Delivery Address</th>
                        <th>Estimated Date of Delivery</th>
                        <th>Delivery Fee</th>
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
                        <td>123 Main St, Cityville</td>
                        <td>2024-06-15</td>
                        <td>₱200</td>
                        <td class="status shipped">Shipped</td>
                        <td>
                            <select class="status-select" onchange="changeStatus(this)">
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="canceled">Canceled</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Justine Gadiane</td>
                        <td><a href="#">Proof3.jpg</a></td>
                        <td>Guppy fish</td>
                        <td>₱7000</td>
                        <td>456 Market Rd, Townsville</td>
                        <td>2024-06-20</td>
                        <td>₱250</td>
                        <td class="status canceled">Canceled</td>
                        <td>
                            <select class="status-select" onchange="changeStatus(this)">
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="canceled">Canceled</option>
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

            if (status === 'shipped') {
                statusCell.textContent = 'Shipped';
                statusCell.className = 'status shipped';
            } else if (status === 'delivered') {
                statusCell.textContent = 'Delivered';
                statusCell.className = 'status delivered';
            } else if (status === 'canceled') {
                statusCell.textContent = 'Canceled';
                statusCell.className = 'status canceled';
            }
        }
    </script>

</body>
</html>
