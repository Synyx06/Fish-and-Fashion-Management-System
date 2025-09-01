<?php
$sound_file = 'sounds/notification.mp3';
if (file_exists($sound_file)) {
    echo "Sound file exists and is located at: " . realpath($sound_file);
    echo "<br>File size: " . filesize($sound_file) . " bytes";
} else {
    echo "Sound file not found at: " . realpath(dirname($sound_file)) . '/' . basename($sound_file);
}
?>

<!-- Test player -->
<audio controls>
    <source src="sounds/notification.mp3" type="audio/mpeg">
    Your browser does not support the audio element.
</audio> 