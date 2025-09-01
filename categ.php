<?php
include 'conn.php';

if (isset($_POST['tank_id'])) {
    $tank_id = (int)$_POST['tank_id']; // Assuming each tank has a unique ID that matches a record in 'cat'
    
    $stmt = $conn->prepare("SELECT registration_id, tank_category, name FROM cat WHERE tank_id = ?");
    $stmt->bind_param("i", $tank_id);
    $stmt->execute();
    $stmt->bind_result($registration_id, $tank_category, $name);

    if ($stmt->fetch()) {
        echo json_encode([
            "registration_id" => $registration_id,
            "tank_category" => $tank_category,
            "name" => $name
        ]);
    } else {
        echo json_encode(["error" => "No details found for this tank."]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Tank ID not provided."]);
}
?>



<!DOCTYPE html>
<html>
<head>
  <title>Tank Details</title>
  <style>
    body {
      font-family: sans-serif;
    }

    .category {
      text-align: center;
      margin-bottom: 20px;
    }

    .tank-container {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .tank {
      width: 200px;
      height: 100px;
      border: 1px solid black;
      text-align: center;
      line-height: 100px;
      cursor: pointer;
    }

    .details-container {
      display: none;
      position: absolute;
      top: 120px;
      left: 50%;
      transform: translateX(-50%);
      background-color: white;
      padding: 20px;
      border: 1px solid black;
      border-radius: 5px;
    }

    .details-container.active {
      display: block;
    }
  </style>
</head>
<body>

  <div class="category">
    <h1>CATEGORY</h1>
  </div>

  <div class="tank-container">
    <div class="tank" data-tank-id="1">tank no 1</div>
    <div class="tank" data-tank-id="2">tank no 2</div>
    <div class="tank" data-tank-id="3">tank no 3</div>
    <div class="tank" data-tank-id="4">tank no 4</div>
  </div>

  <div class="tank-container">
    <div class="tank" data-tank-id="5">tank no 5</div>
    <div class="tank" data-tank-id="6">tank no 6</div>
    <div class="tank" data-tank-id="7">tank no 7</div>
    <div class="tank" data-tank-id="8">tank no 8</div>
  </div>

  <div class="details-container" id="details">
    <h2 id="tank-name"></h2>
    <p id="tank-description"></p>
  </div>

  <script>
    const tanks = document.querySelectorAll('.tank');
    const detailsContainer = document.getElementById('details');

    tanks.forEach((tank) => {
      tank.addEventListener('click', () => {
        const tankId = tank.getAttribute('data-tank-id');
        console.log('Tank clicked:', tankId); // Log the tank ID

        // Fetch registration_id, tank_category, and name from the server
        fetch('get_tank_details.php?tank_id=' + tankId)
          .then(response => response.json())
          .then(data => {
            if (data.error) {
              console.error(data.error);
              document.getElementById('tank-name').innerText = 'Error';
              document.getElementById('tank-description').innerText = data.error;
            } else {
              document.getElementById('tank-name').innerText = 'Tank ' + tankId + ': ' + data.name;
              document.getElementById('tank-description').innerText = 'Category: ' + data.tank_category + ', Registration ID: ' + data.registration_id;
            }
            detailsContainer.classList.add('active');
          })
          .catch(error => {
            console.error('Error fetching tank details:', error);
          });
      });
    });
  </script>
</body>
</html>
