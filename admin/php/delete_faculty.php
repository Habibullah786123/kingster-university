<?php
// Database connection
include "connect.php";

// Check if faculty_id is set
if (isset($_POST['faculty_id'])) {
    $faculty_id = $_POST['faculty_id'];

    // Delete associated education and skills
    $stmtEdu = $conn->prepare("DELETE FROM education WHERE profile_id = ?");
    $stmtEdu->bind_param("i", $faculty_id);
    $stmtEdu->execute();

    $stmtSkill = $conn->prepare("DELETE FROM skills WHERE profile_id = ?");
    $stmtSkill->bind_param("i", $faculty_id);
    $stmtSkill->execute();

    // Delete the profile data
    $stmt = $conn->prepare("DELETE FROM teacher_profiles WHERE id = ?");
    $stmt->bind_param("i", $faculty_id);

    if ($stmt->execute()) {
        echo "<script>alert('Faculty member deleted successfully.'); window.location.href='../faculty.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $stmtEdu->close();
    $stmtSkill->close();
}

$conn->close();
?>
