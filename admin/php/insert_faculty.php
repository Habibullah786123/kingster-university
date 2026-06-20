<?php
// Database connection
include "connect.php";
// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $position = $_POST['position'];
    $biography = $_POST['biography'];

    // Handle profile image upload
    $profileImage = $_FILES['profile_image'];
    $targetDir = "../images/"; // Folder to save images
    $targetFile = $targetDir . basename($profileImage['name']);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Validate image
    $check = getimagesize($profileImage['tmp_name']);
    if ($check === false) {
        die("File is not an image.");
    }

    // Move file to uploads directory
    if (!move_uploaded_file($profileImage['tmp_name'], $targetFile)) {
        die("Error uploading image.");
    }

    // Insert profile data into database
    $stmt = $conn->prepare("INSERT INTO teacher_profiles (name, email, contact, position, biography, image_path) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $contact, $position, $biography, $targetFile);

    if ($stmt->execute()) {
        $profile_id = $stmt->insert_id;

        // Insert education
        if (!empty($_POST['education'])) {
            foreach ($_POST['education'] as $edu) {
                $degree = $edu['degree'];
                $institution = $edu['institution'];
                $stmtEdu = $conn->prepare("INSERT INTO education (profile_id, degree, institution) VALUES (?, ?, ?)");
                $stmtEdu->bind_param("iss", $profile_id, $degree, $institution);
                $stmtEdu->execute();
            }
        }

        // Insert skills
        if (!empty($_POST['skills'])) {
            foreach ($_POST['skills'] as $skill) {
                $skillName = $skill['skill_name'];
                $percentage = $skill['percentage'];

                $stmtSkill = $conn->prepare("INSERT INTO skills (profile_id, skill_name, percentage) VALUES (?, ?, ?)");
                $stmtSkill->bind_param("isi", $profile_id, $skillName, $percentage);
                $stmtSkill->execute();
            }
        }
        echo "<script>alert(' Add successfully.'); window.location.href='../faculty.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
