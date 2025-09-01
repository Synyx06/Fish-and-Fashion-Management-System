<?php
include 'conn.php'; // Include your database connection

// Include SweetAlert2 library
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Upload Proof of Delivery</title>
</head>
<body>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the order_id is set and valid
    if (isset($_POST['order_id']) && !empty($_POST['order_id'])) {
        $order_id = intval($_POST['order_id']);
    } else {
        echo "<script>
                Swal.fire('Error', 'Order ID is missing.', 'error').then(() => {
                    window.location.href = 'order_details.php?order_id=$order_id';
                });
              </script>";
        exit;
    }

    // Check if the file was uploaded without errors
    if (isset($_FILES['proof_of_delivery']) && $_FILES['proof_of_delivery']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "proof_of_delivery/"; // Ensure this path is correct
        $target_file = $target_dir . basename($_FILES["proof_of_delivery"]["name"]);
        
        // Check if file is a valid image
        $check = getimagesize($_FILES["proof_of_delivery"]["tmp_name"]);
        if ($check === false) {
            echo "<script>
                    Swal.fire('Error', 'File is not an image.', 'error').then(() => {
                        window.location.href = 'order_details.php?order_id=$order_id';
                    });
                  </script>";
            exit;
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            echo "<script>
                    Swal.fire('Error', 'Sorry, file already exists.', 'error').then(() => {
                        window.location.href = 'order_details.php?order_id=$order_id';
                    });
                  </script>";
            exit;
        }

        // Check file size
        if ($_FILES["proof_of_delivery"]["size"] > 500000) {
            echo "<script>
                    Swal.fire('Error', 'Sorry, your file is too large.', 'error').then(() => {
                        window.location.href = 'order_details.php?order_id=$order_id';
                    });
                  </script>";
            exit;
        }

        // Allow certain file formats
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            echo "<script>
                    Swal.fire('Error', 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.', 'error').then(() => {
                        window.location.href = 'order_details.php?order_id=$order_id';
                    });
                  </script>";
            exit;
        }

        // Attempt to move the uploaded file
        if (move_uploaded_file($_FILES["proof_of_delivery"]["tmp_name"], $target_file)) {
            // Update the database with the proof of delivery path
            $sql = "UPDATE orders SET proof_of_delivery = ? WHERE order_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $target_file, $order_id);
            $stmt->execute();

            // Check for errors in the SQL execution
            if ($stmt->error) {
                echo "<script>
                        Swal.fire('Database Error', 'Error updating proof of delivery: " . $stmt->error . "', 'error').then(() => {
                            window.location.href = 'order_details.php?order_id=$order_id';
                        });
                      </script>";
            } else {
                if ($stmt->affected_rows > 0) {
                    echo "<script>
                            Swal.fire({
                                title: 'Success!',
                                text: 'The file has been uploaded successfully.',
                                icon: 'success'
                            }).then(() => {
                                window.location.href = 'order_details.php?order_id=$order_id';
                            });
                          </script>";
                } else {
                    echo "<script>
                            Swal.fire('No Changes', 'No changes were made to the database.', 'warning').then(() => {
                                window.location.href = 'order_details.php?order_id=$order_id';
                            });
                          </script>";
                }
            }

            $stmt->close();
        } else {
            echo "<script>
                    Swal.fire('Error', 'Sorry, there was an error moving your file.', 'error').then(() => {
                        window.location.href = 'order_details.php?order_id=$order_id';
                    });
                  </script>";
        }
    } else {
        echo "<script>
                Swal.fire('Error', 'No file was uploaded or there was an upload error: " . $_FILES['proof_of_delivery']['error'] . "', 'error').then(() => {
                    window.location.href = 'order_details.php?order_id=$order_id';
                });
              </script>";
    }
} else {
    echo "<script>
            Swal.fire('Error', 'Invalid request method.', 'error').then(() => {
                window.location.href = 'order_details.php?order_id=$order_id';
            });
          </script>";
}

$conn->close();
?>

</body>
</html>