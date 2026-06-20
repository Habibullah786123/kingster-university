<?php
include "connect.php";
// Get user ID from the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare delete statement
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('User deleted successfully'); window.location.href='../users.php';</script>";
    } else {
        echo "<script>alert('Error deleting user: " . $stmt->error . "');window.location.href='../users.php';</script>";
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>