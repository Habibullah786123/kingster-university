<?php
// Database connection
include "connect.php";
// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $portfolio_name = $_POST['portfolio_name'];
    $portfolio_title = $_POST['portfolio_title'];
    $portfolio_description = $_POST['portfolio_description'];

    // Insert into events table
    $sql = "INSERT INTO portfolio (portfolio_name, portfolio_title,  portfolio_description)
            VALUES ('$portfolio_name', '$portfolio_title', '$portfolio_description')";

    if ($conn->query($sql) === TRUE) {
        $event_id = $conn->insert_id; // Get the last inserted event ID

        // Handling file uploads
        $target_dir = "../images/";
        foreach ($_FILES['portfolio_images']['name'] as $key => $name) {
            $target_file = $target_dir . basename($_FILES["portfolio_images"]["name"][$key]);
            if (move_uploaded_file($_FILES["portfolio_images"]["tmp_name"][$key], $target_file)) {
                // Insert image path into event_images table
                $image_sql = "INSERT INTO portfolio_images (portfolio_id, image_path) VALUES ($event_id, '$target_file')";
                $conn->query($image_sql);
            }
        }
        echo "<script>alert(' Add successfully.'); window.location.href='../portfolio.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
