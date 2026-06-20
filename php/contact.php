<?php
// Database connection details
include "../connect.php";
// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize user inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        echo "All fields are required.";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit();
    }

    // Prepare the SQL statement
    $sql = "INSERT INTO contact_submissions (name, email, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $message); // "sss" means all parameters are strings

        // Execute the statement
        if ($stmt->execute()) {
            echo "Message sent successfully!";
            // Optionally, redirect or display a success message
            echo "<script>alert(' Message sent successfully!'); window.location.href='../contact.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close(); // Close the statement
    } else {
        echo "Failed to prepare the statement: " . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
