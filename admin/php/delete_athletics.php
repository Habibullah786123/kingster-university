<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = intval($_POST['event_id']); // Convert to integer for safety

    // Fetch image paths associated with the event
    $sql_images = "SELECT image_path FROM athletics_images WHERE athletics_id = $event_id";
    $result_images = $conn->query($sql_images);
    
    // Check if images exist and delete them
    if ($result_images->num_rows > 0) {
        while ($image = $result_images->fetch_assoc()) {
            $image_path = $image['image_path'];
            // Delete the image file from the server
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }

    // Delete images from the gallery_images table
    $sql_delete_images = "DELETE FROM athletics_images WHERE athletics_id = $event_id";
    $conn->query($sql_delete_images);

    // Delete the event from the gallery
    $sql_delete_event = "DELETE FROM athletics WHERE id = $event_id";
    if ($conn->query($sql_delete_event) === TRUE) {
        // Redirect or display success message
        header("Location: ../athletics.php"); // Redirect to gallery page after deletion
        exit; // Ensure script execution stops after redirection
    } else {
        // Handle error
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
