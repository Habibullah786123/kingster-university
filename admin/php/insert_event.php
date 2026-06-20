<?php
// Database connection
include "connect.php";
// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $event_description = $_POST['event_description'];

    // Insert into events table
    $sql = "INSERT INTO events (event_name, event_date, event_time, event_description)
            VALUES ('$event_name', '$event_date', '$event_time', '$event_description')";

    if ($conn->query($sql) === TRUE) {
        $event_id = $conn->insert_id; // Get the last inserted event ID

        // Handling file uploads
        $target_dir = "../images/";
        foreach ($_FILES['event_images']['name'] as $key => $name) {
            $target_file = $target_dir . basename($_FILES["event_images"]["name"][$key]);
            if (move_uploaded_file($_FILES["event_images"]["tmp_name"][$key], $target_file)) {
                // Insert image path into event_images table
                $image_sql = "INSERT INTO event_images (event_id, image_path) VALUES ($event_id, '$target_file')";
                $conn->query($image_sql);
            }
        }
        echo "<script>alert(' Add successfully.'); window.location.href='../event.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
