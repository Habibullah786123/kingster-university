<?php 
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $portfolio_id = intval($_POST['portfolio_id']); // Convert to integer for safety

    // Fetch image paths associated with the portfolio
    $sql_images = "SELECT image_path FROM portfolio_images WHERE portfolio_id = $portfolio_id";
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

    // Delete images from the portfolio_images table
    $sql_delete_images = "DELETE FROM portfolio_images WHERE portfolio_id = $portfolio_id";
    $conn->query($sql_delete_images);

    // Delete the portfolio from the portfolio table
    $sql_delete_portfolio = "DELETE FROM portfolio WHERE id = $portfolio_id";
    if ($conn->query($sql_delete_portfolio) === TRUE) {
        // Redirect or display success message
        header("Location: ../portfolio.php"); // Redirect to portfolio page after deletion
        exit; // Ensure script execution stops after redirection
    } else {
        // Handle error
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
