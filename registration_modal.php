<?php
include 'conn.php';

$showcase_id = isset($_GET['showcase_id']) ? mysqli_real_escape_string($conn, $_GET['showcase_id']) : '';
$registration_id = isset($_GET['registration_id']) ? mysqli_real_escape_string($conn, $_GET['registration_id']) : '';

// Get registration details
$query = "SELECT r.*, s.title as event_title, 
          GROUP_CONCAT(w.award_name) as awards
          FROM registration r 
          JOIN showcase s ON r.showcase_id = s.showcase_id 
          LEFT JOIN winners w ON r.registration_id = w.registration_id
          WHERE r.showcase_id = '$showcase_id' 
          AND r.registration_id = '$registration_id'
          GROUP BY r.registration_id";

$result = mysqli_query($conn, $query);
$registration = mysqli_fetch_assoc($result);

// Return the modal HTML
?>
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title">Registration Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($registration['name']); ?></p>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($registration['category']); ?></p>
                <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($registration['phone_number']); ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Event:</strong> <?php echo htmlspecialchars($registration['event_title']); ?></p>
                <p><strong>Awards:</strong> <?php echo $registration['awards'] ? htmlspecialchars($registration['awards']) : 'No awards yet'; ?></p>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="add_award.php?category=<?php echo urlencode($registration['category']); ?>&registration_id=<?php echo $registration['registration_id']; ?>&event_id=<?php echo $showcase_id; ?>" 
           class="btn btn-success">
            Add/Edit Awards
        </a>
    </div>
</div>

<script>
// Automatically show the modal when the page loads
$(document).ready(function() {
    $('#registrationModal').modal('show');
});
</script> 