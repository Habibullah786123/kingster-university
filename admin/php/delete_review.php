<?php
// Database connection
include "connect.php";

// Check if 'id' is set in the GET request
if (isset($_GET['id'])) {
    $reviewId = (int)$_GET['id'];

    // Delete query
    $deleteSql = "DELETE FROM reviews WHERE id = $reviewId";

    if ($conn->query($deleteSql) === TRUE) {
        // Display success alert and redirect
        echo "<script>
                alert('Review deleted successfully!');
                window.location.href = '../reviews.php';
              </script>";
    } else {
        echo "Error deleting review: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>
