<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uploadDir = "uploads/";
    $uploadFile = $uploadDir . basename($_FILES["pdf_file"]["name"]);
    
    // Get showcase_id and title from the form
    list($showcase_id, $title) = explode('|', $_POST['showcase_info']);

    // Set the date to the current date and time
    $date = date('Y-m-d H:i:s');

    if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $uploadFile)) {
        // File uploaded successfully, now insert into database
        include 'conn.php';

        $fileName = $_FILES["pdf_file"]["name"];
        $fileData = file_get_contents($uploadFile);
        $stmt = $conn->prepare("INSERT INTO pdf_files (file_name, file_data, showcase_id, title, date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $fileName, $fileData, $showcase_id, $title, $date);

        if ($stmt->execute()) {
            echo "PDF file uploaded and saved to database successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "Error uploading file.";
    }
}
?>
