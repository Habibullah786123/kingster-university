<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $imagePath = $_FILES['image']['tmp_name'];

        // Handle image update logic here (e.g., move_uploaded_file, update database)
        if (!empty($imagePath)) {
            $targetPath = "../images/" . basename($_FILES["image"]["name"]);
            move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);

            $sql = "UPDATE home_slider SET image_path = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $targetPath, $id);
            $stmt->execute();
        }
    }

    if (isset($_POST['delete'])) {
        $id = $_POST['id'];

        // Handle deletion logic here (delete from database)
        $sql = "DELETE FROM home_slider WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

$conn->close(); // Close the connection
header("Location: ../home_slider.php"); // Redirect back to the upload page
exit();
