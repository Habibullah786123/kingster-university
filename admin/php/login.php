<?php
// Start the session
session_start();

// Database connection
include "connect.php";
// Handle login submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get email and password from form
    $email = trim($_POST['email']);
    $pass = trim($_POST['pass']);

    // Prepare and bind
    $stmt = $conn->prepare("SELECT id, user_name, user_password FROM users WHERE user_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if email exists
    if ($stmt->num_rows > 0) {
        // Email exists, now verify password
        $stmt->bind_result($id, $user_name, $hashed_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($pass, $hashed_password)) {
            // Password is correct, create session variables
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $user_name;

            // Redirect to a logged-in page
            header("Location: ../index.php");
            exit();
        } else {
            // Invalid password
            $error_message = "Invalid password.";
        }
    } else {
        // Invalid email
        $error_message = "Invalid email address.";
    }

    // If there was an error, you can redirect back with an error message
    if (isset($error_message)) {
        echo "<script>alert('$error_message'); window.history.back();</script>";
    }

    $stmt->close();
}

// Close the connection
$conn->close();
?>