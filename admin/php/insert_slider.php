<?php
include "connect.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_path = '../images/' . basename($_FILES['image']['name']);

        // Move uploaded file to the 'uploads' directory
        if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            // Insert image path into the database
            $sql = "INSERT INTO home_slider (image_path) VALUES ('$image_path')";

            if ($conn->query($sql) === TRUE) {
                header("location: ../home_slider.php");
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Failed to upload image.";
        }
    }
}

$conn->close();
?>
