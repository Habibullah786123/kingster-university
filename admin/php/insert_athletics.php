<?php
// insert_gallery.php

// Database connection
include "connect.php"; // Ensure this file has the correct database connection details

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $title = $_POST['title'];
    $date = $_POST['date'];
    $description = $_POST['discription'];

    // Insert data into the athletics table
    $sql_insert = "INSERT INTO athletics (title, date, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("sss", $title, $date, $description);

    if ($stmt->execute()) {
        $athletics_id = $stmt->insert_id; // Get the last inserted ID

        // Handle image uploads
        if (isset($_FILES['images'])) {
            $target_directory = "../images/"; // Ensure this directory exists and is writable

            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                $file_name = basename($_FILES['images']['name'][$key]);
                $target_file = $target_directory . $file_name;

                // Move the uploaded file to the target directory
                if (move_uploaded_file($tmp_name, $target_file)) {
                    // Insert image path into athletics_images table
                    $sql_image_insert = "INSERT INTO athletics_images (athletics_id, image_path) VALUES (?, ?)";
                    $stmt_image = $conn->prepare($sql_image_insert);
                    $stmt_image->bind_param("is", $athletics_id, $target_file);
                    $stmt_image->execute();
                }
            }
        }
        echo "<script>alert('Athletics Add successfully.'); window.location.href='../athletics.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statements
    $stmt->close();
    $conn->close();
}
?>
