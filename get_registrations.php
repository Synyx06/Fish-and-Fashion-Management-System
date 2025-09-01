<?php
include 'conn.php';

if (isset($_GET['event_id'])) {
    $showcase_id = mysqli_real_escape_string($conn, $_GET['event_id']);

    // Updated query to include winners table
    $query = "SELECT r.*, s.title as event_title 
              FROM registration r 
              JOIN showcase s ON r.showcase_id = s.showcase_id 
              WHERE r.showcase_id = '$showcase_id' AND r.status = 'accepted'";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table class='registrations-table'>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Category</th>
                        <th>Current Awards</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";

        while ($row = mysqli_fetch_assoc($result)) {
            // Fetch all awards for this registration
            $awards_query = "SELECT GROUP_CONCAT(ca.award_name SEPARATOR ', ') as awards 
                             FROM winners w 
                             JOIN category_awards ca ON w.award_id = ca.award_id 
                             WHERE w.registration_id = '{$row['registration_id']}' 
                             GROUP BY w.registration_id";
            $awards_result = mysqli_query($conn, $awards_query);
            
            // Check if the query returned any results
            if ($awards_result && mysqli_num_rows($awards_result) > 0) {
                $awards_display = mysqli_fetch_assoc($awards_result)['awards'] ?: 'No awards';
            } else {
                $awards_display = 'No awards'; // Default message if no awards found
            }

            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['phone_number']}</td>
                    <td>{$row['category']}</td>
                    <td>" . htmlspecialchars($awards_display) . "</td>
                    <td>
                        <a href='add_award.php?category=" . urlencode($row['category']) . 
                           "&registration_id=" . $row['registration_id'] . 
                           "&event_id=" . $showcase_id . "' 
                           class='btn btn-success action-btn'>
                            Add New Award
                        </a>
                    </td>
                  </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>No registrations found for this event.</p>";
    }
} else {
    echo "<p>No event ID provided.</p>";
}
?>

<script>
function assignAward(registrationId, category) {
    console.log('Assign award called:', registrationId, category);
    document.getElementById('registration_id').value = registrationId;
    document.getElementById('categoryDisplay').textContent = 'Category: ' + category;
    
    // Show assign award modal
    document.getElementById('awardModal').style.display = 'block';
    
    // Fetch awards for category
    fetch('get_category_awards.php?category=' + encodeURIComponent(category))
        .then(response => response.json())
        .then(awards => {
            const awardSelect = document.getElementById('awardSelect');
            awardSelect.innerHTML = '<option value=\"\">Select Award</option>';
            awards.forEach(function(award) {
                awardSelect.innerHTML += '<option value=\"' + award.id + '\">' + award.name + '</option>';
            });
        })
        .catch(error => console.error('Error:', error));
}

function addAward() {
    document.getElementById('addAwardModal').style.display = 'block';
    document.getElementById('newAwardName').value = '';
    document.getElementById('newAwardCategory').value = '';
}

function closeAddAwardModal() {
    document.getElementById('addAwardModal').style.display = 'none';
}

function saveNewAward() {
    const awardName = document.getElementById('newAwardName').value;
    const category = document.getElementById('newAwardCategory').value;
    
    if (!awardName || !category) {
        alert('Please fill in all fields');
        return;
    }
    
    fetch('save_new_award.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'award_name=' + encodeURIComponent(awardName) + '&category=' + encodeURIComponent(category)
    })
    .then(response => response.text())
    .then(data => {
        if(data === 'success') {
            alert('Award added successfully!');
            closeAddAwardModal();
            // Optional: refresh the page or update the awards list
            location.reload();
        } else {
            alert('Error: ' + data);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding award');
    });
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('addAwardModal');
    if (event.target == modal) {
        closeAddAwardModal();
    }
}
</script>

<div id='awardModal' class='modal'>
    <div class='modal-content'>
        <div class='modal-header'>
            <h3>Assign Award</h3>
            <span class='close' onclick='closeAwardModal()'>&times;</span>
        </div>
        <div class='modal-body'>
            <div id='categoryDisplay' class='category-label'></div>
            <div class='form-group'>
                <label for='awardSelect'>Select Award:</label>
                <select id='awardSelect' name='award_type' required>
                    <option value=''>Select Award</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div id='addAwardModal' class='modal'>
    <div class='modal-content'>
        <div class='modal-header'>
            <h3>Add New Award</h3>
            <span class='close' onclick='closeAddAwardModal()'>&times;</span>
        </div>
        <div class='modal-body'>
            <form id='addAwardForm'>
                <div class='form-group'>
                    <label for='newAwardName'>Award Name:</label>
                    <input type='text' id='newAwardName' class='form-control' required placeholder='Enter award name'>
                </div>
                <div class='form-group'>
                    <label for='newAwardCategory'>Category:</label>
                    <input type='text' id='newAwardCategory' class='form-control' required placeholder='Enter category'>
                </div>
                <div class='modal-footer'>
                    <button type='button' class='btn btn-secondary' onclick='closeAddAwardModal()'>Cancel</button>
                    <button type='button' class='btn btn-primary' onclick='saveNewAward()'>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    position: relative;
    background-color: #fff;
    margin: 5% auto;
    width: 100%;
    max-width: 800px;
    border-radius: 8px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.16);
}

.modal-header {
    padding: 1rem;
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
    color: #333;
}

.modal-body {
    padding: 1rem;
}

.modal-footer {
    padding: 1rem;
    border-top: 1px solid #dee2e6;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: .5rem;
    font-weight: 500;
    color: #212529;
}

.form-group input {
    width: 100%;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    transition: border-color 0.15s ease-in-out;
}

.btn {
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1;
    border-radius: 0.25rem;
    cursor: pointer;
}

.btn-secondary {
    color: #fff;
    background-color: #6c757d;
    border: 1px solid #6c757d;
}

.btn-success {
    color: #fff;
    background-color: #28a745;
    border: 1px solid #28a745;
}

.close {
    font-size: 1.5rem;
    font-weight: 700;
    color: #000;
    opacity: .5;
    cursor: pointer;
    padding: 0;
    background: transparent;
    border: 0;
}

.close:hover {
    opacity: .75;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .modal-content {
        width: 95%;
        margin: 10% auto;
    }
}

.action-btn {
    margin-right: 10px;  /* Add margin to the right of each button */
    margin-bottom: 5px;  /* Add margin to bottom for mobile stacking */
}

.action-btn:last-child {
    margin-right: 0;  /* Remove margin from last button */
}

/* Optional: Make buttons stack nicely on mobile */
@media (max-width: 768px) {
    .action-btn {
        display: block;
        width: 100%;
    }
}
</style>

<div class="modal fade" id="registrationModal" tabindex="-1" role="dialog" aria-labelledby="registrationModalLabel" aria-hidden="true">
    <!-- Modal content will be loaded here -->
</div>

<script>
// Function to load registration modal
function loadRegistrationModal(showcase_id, registration_id) {
    $.get('registration_modal.php', {
        showcase_id: showcase_id,
        registration_id: registration_id
    }, function(data) {
        $('#registrationModal').html(data);
        $('#registrationModal').modal('show');
    });
}

// If there are URL parameters for showcase_id and registration_id, show the modal
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const showcase_id = urlParams.get('showcase_id');
    const registration_id = urlParams.get('registration_id');
    
    if (showcase_id && registration_id) {
        loadRegistrationModal(showcase_id, registration_id);
    }
});
</script>
