<?php
// insert_event.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Database connection
    include "connect.php";

    // Insert event details
    $title = $_POST['title'];
    $date = $_POST['date'];
    $caption = $_POST['caption'];

    $sql = "INSERT INTO gallery (title, date, caption) VALUES ('$title', '$date', '$caption')";
    
    if ($conn->query($sql) === TRUE) {
        // Get the last inserted event ID
        $gallery_id = $conn->insert_id;

        // Loop through the uploaded images
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $imagePath = '../images/' . basename($_FILES['images']['name'][$key]);
            
            // Upload the image
            if (move_uploaded_file($tmp_name, $imagePath)) {
                // Insert the image path into the event_images table
                $sql_image = "INSERT INTO gallery_images (gallery_id, image_path) VALUES ('$gallery_id', '$imagePath')";
                $conn->query($sql_image);
            } else {
                echo "Image upload failed for file: " . $_FILES['images']['name'][$key];
            }
        }
        echo "<script>alert('Gallery Add successfully.'); window.location.href='../gallery.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
