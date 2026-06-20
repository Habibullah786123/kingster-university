<?php
// update_faculty.php

include "connect.php"; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $faculty_id = intval($_GET['id']); // Convert to integer for safety

    // Prepare update statement for the faculty profile
    $sql = "UPDATE teacher_profiles SET name = ?, email = ?, contact = ?, position = ?, biography = ?, image_path = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    // Handle image upload if a new image is provided
    $image_path = $_POST['current_image'] ?? ''; // Current image if no new image is uploaded
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "../images/";
        $image_path = $target_dir . basename($_FILES["profile_image"]["name"]);
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $image_path); // Move the uploaded file
    }

    $stmt->bind_param("ssssssi", $_POST['name'], $_POST['email'], $_POST['contact'], $_POST['position'], $_POST['biography'], $image_path, $faculty_id);
    $stmt->execute();

    // Update education records
    $sqlEdu = "DELETE FROM education WHERE profile_id = ?";
    $stmtEdu = $conn->prepare($sqlEdu);
    $stmtEdu->bind_param("i", $faculty_id);
    $stmtEdu->execute();

    if (isset($_POST['education'])) {
        $sqlEduInsert = "INSERT INTO education (profile_id, degree, institution) VALUES (?, ?, ?)";
        $stmtEduInsert = $conn->prepare($sqlEduInsert);

        foreach ($_POST['education'] as $edu) {
            $stmtEduInsert->bind_param("iss", $faculty_id, $edu['degree'], $edu['institution']);
            $stmtEduInsert->execute();
        }
        $stmtEduInsert->close();
    }

    // Update skills records
    $sqlSkill = "DELETE FROM skills WHERE profile_id = ?";
    $stmtSkill = $conn->prepare($sqlSkill);
    $stmtSkill->bind_param("i", $faculty_id);
    $stmtSkill->execute();

    if (isset($_POST['skills'])) {
        $sqlSkillInsert = "INSERT INTO skills (profile_id, skill_name, percentage) VALUES (?, ?, ?)";
        $stmtSkillInsert = $conn->prepare($sqlSkillInsert);

        foreach ($_POST['skills'] as $skill) {
            $stmtSkillInsert->bind_param("isi", $faculty_id, $skill['skill_name'], $skill['percentage']);
            $stmtSkillInsert->execute();
        }
        $stmtSkillInsert->close();
    }

    // Close statements and connection
    $stmt->close();
    $stmtEdu->close();
    $stmtSkill->close();
    $conn->close();

    // Redirect back to faculty profile or list
    header("Location: ../faculty.php?update=success");
    exit();
} else {
    echo "Invalid request.";
}
?>
