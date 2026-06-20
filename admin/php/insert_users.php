<?php
// Database connection
include "connect.php";
// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['user_name'];
    $user_role = $_POST['user_role'];
    $user_email = $_POST['user_email'];
    $user_cnic = $_POST['user_cnic'];
    $user_phone = $_POST['user_phone'];
    $user_password = password_hash($_POST['user_password'], PASSWORD_DEFAULT); // Hash the password
    $user_image = $_FILES['user_image'];

    // Check if CNIC or Email already exists
    $check_query = $conn->prepare("SELECT * FROM users WHERE user_email = ? OR user_cnic = ?");
    $check_query->bind_param("ss", $user_email, $user_cnic);
    $check_query->execute();
    $result = $check_query->get_result();

    if ($result->num_rows > 0) {
        // User with the same email or CNIC exists
        if ($result->fetch_assoc()['user_email'] === $user_email) {
            echo "<script>alert('Email already exists. Please use a different email.'); window.location.href='../users.php';</script>";
        }
        if ($result->fetch_assoc()['user_cnic'] === $user_cnic) {
            echo "<script>alert('CNIC already exists. Please use a different CNIC.'); window.location.href='../users.php';</script>";
        }
    } else {
        // Handle file upload
        $target_dir = "../images/"; // Ensure this directory exists and has appropriate permissions
        $target_file = $target_dir . basename($user_image["name"]);
        
        if (move_uploaded_file($user_image["tmp_name"], $target_file)) {
            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO users (user_name, user_role, user_email, user_cnic, user_phone, user_password, user_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $user_name, $user_role, $user_email, $user_cnic, $user_phone, $user_password, $target_file);
            
            // Execute the statement
            if ($stmt->execute()) {
                echo "<script>alert('New record created successfully'); window.location.href='../users.php';</script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            
            // Close the statement
            $stmt->close();
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.');window.location.href='../users.php';</script>";
        }
    }

    // Close the prepared statement
    $check_query->close();
}

// Close the connection
$conn->close();
?>