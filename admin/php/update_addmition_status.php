<?php
// Database connection details
include "connect.php";
// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $current_status = $_POST['current_status'];

    // Determine the new status
    $new_status = ($current_status == 'active') ? 'deactive' : 'active';

    // Update the status in the database
    $sql = "UPDATE admission_status SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("si", $new_status, $id);

        if ($stmt->execute()) {
            // Redirect back to the page after updating
            header("Location: ../addmition.php"); // Adjust to wherever your status display page is
            exit();
        } else {
            echo "Failed to update status: " . $stmt->error;
        }
        
        $stmt->close(); // Close the statement
    } else {
        echo "Failed to prepare the statement: " . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
