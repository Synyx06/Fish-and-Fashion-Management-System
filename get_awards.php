<?php
include 'conn.php';

if(isset($_GET['registration_id']) && isset($_GET['category'])) {
    $registration_id = mysqli_real_escape_string($conn, $_GET['registration_id']);
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    
    // Get currently assigned awards
    $assigned_query = "SELECT * FROM entry_awards 
                      WHERE registration_id = '$registration_id'";
    $assigned_result = mysqli_query($conn, $assigned_query);
    
    // Get all possible awards for this category
    $awards_query = "SELECT * FROM category_awards 
                    WHERE category = '$category'";
    $awards_result = mysqli_query($conn, $awards_query);
    
    echo "<form id='awardForm' onsubmit='saveAwards(event, $registration_id)'>
            <div class='awards-container'>";
    
    while($award = mysqli_fetch_assoc($awards_result)) {
        $is_checked = false;
        if(mysqli_num_rows($assigned_result) > 0) {
            mysqli_data_seek($assigned_result, 0);
            while($assigned = mysqli_fetch_assoc($assigned_result)) {
                if($assigned['award_id'] == $award['award_id']) {
                    $is_checked = true;
                    break;
                }
            }
        }
        
        echo "<div class='award-item'>
                <label>
                    <input type='checkbox' name='awards[]' value='{$award['award_id']}' 
                    " . ($is_checked ? 'checked' : '') . ">
                    <span class='award-name'>{$award['award_name']}</span>
                </label>
              </div>";
    }
    
    echo "</div>
          <button type='submit' class='save-awards-btn'>Save Awards</button>
          </form>
          
          <style>
          .awards-container {
              display: grid;
              grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
              gap: 15px;
              padding: 15px;
          }
          .award-item {
              border: 1px solid #ddd;
              padding: 10px;
              border-radius: 4px;
              background-color: #f9f9f9;
          }
          .award-name {
              margin-left: 10px;
          }
          .save-awards-btn {
              margin-top: 15px;
              padding: 8px 16px;
              background-color: #4CAF50;
              color: white;
              border: none;
              border-radius: 4px;
              cursor: pointer;
          }
          .save-awards-btn:hover {
              background-color: #45a049;
          }
          </style>
          
          <script>
          function saveAwards(event, registrationId) {
              event.preventDefault();
              const form = event.target;
              const formData = new FormData(form);
              formData.append('registration_id', registrationId);
              
              fetch('save_awards.php', {
                  method: 'POST',
                  body: formData
              })
              .then(response => response.text())
              .then(data => {
                  alert('Awards saved successfully!');
                  closeAwardsModal();
              })
              .catch(error => {
                  alert('Error saving awards');
                  console.error('Error:', error);
              });
          }
          </script>";
} else {
    echo "<p>Missing required information.</p>";
}
?> 