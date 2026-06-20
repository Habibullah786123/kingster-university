<?php
include '../connect.php'; // Your database connection

// Function to clean the input data
function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Initialize variables for form data
$for_class = cleanInput($_POST['for-class']);
$name = cleanInput($_POST['name']);
$nationality = cleanInput($_POST['nationality']);
$religion = cleanInput($_POST['religion']);
$gender = cleanInput($_POST['gender']);
$dob = cleanInput($_POST['dob']);
$place_of_birth = cleanInput($_POST['place-of-birth']);
$address = cleanInput($_POST['address']);
$languages = cleanInput($_POST['languages']);

// Parent's Information
$father_name = cleanInput($_POST['father-name']);
$father_cnic = cleanInput($_POST['father-cnic']);
$father_qualification = cleanInput($_POST['father-qualification']);
$father_occupation = cleanInput($_POST['father-occupation']);
$father_mobile = cleanInput($_POST['father-mobile']);
$father_office_address = cleanInput($_POST['father-office-address']);
$father_office_contact = cleanInput($_POST['father-office-contact']);
$father_email = cleanInput($_POST['father-email']);

$mother_name = cleanInput($_POST['mother-name']);
$mother_cnic = cleanInput($_POST['mother-cnic']);
$mother_qualification = cleanInput($_POST['mother-qualification']);
$mother_occupation = cleanInput($_POST['mother-occupation']);
$mother_mobile = cleanInput($_POST['mother-mobile']);
$mother_office_address = cleanInput($_POST['mother-office-address']);
$mother_office_contact = cleanInput($_POST['mother-office-contact']);
$mother_email = cleanInput($_POST['mother-email']);

// Guardian's Information
$guardian_relation = cleanInput($_POST['guardian-relation']);
if ($guardian_relation == "father" || $guardian_relation == "mother") {
    // If father or mother is selected, use the same data
    if ($guardian_relation == "father") {
        $guardian_name = $father_name;
        $guardian_cnic = $father_cnic;
        $guardian_qualification = $father_qualification;
        $guardian_occupation = $father_occupation;
        $guardian_mobile = $father_mobile;
        $guardian_office_address = $father_office_address;
        $guardian_office_contact = $father_office_contact;
        $guardian_email = $father_email;
    } else {
        $guardian_name = $mother_name;
        $guardian_cnic = $mother_cnic;
        $guardian_qualification = $mother_qualification;
        $guardian_occupation = $mother_occupation;
        $guardian_mobile = $mother_mobile;
        $guardian_office_address = $mother_office_address;
        $guardian_office_contact = $mother_office_contact;
        $guardian_email = $mother_email;
    }
} else {
    // If another relation is selected, use the provided guardian data
    $guardian_name = cleanInput($_POST['guardian-name']);
    $guardian_cnic = cleanInput($_POST['guardian-cnic']);
    $guardian_qualification = cleanInput($_POST['guardian-qualification']);
    $guardian_occupation = cleanInput($_POST['guardian-occupation']);
    $guardian_mobile = cleanInput($_POST['guardian-mobile']);
    $guardian_office_address = cleanInput($_POST['guardian-address']);
    $guardian_office_contact = cleanInput($_POST['guardian-office-contact']);
    $guardian_email = cleanInput($_POST['guardian-email']);
}

// Last school information
$last_school = cleanInput($_POST['last-school']);
$last_class = cleanInput($_POST['last-class']);
$last_result = cleanInput($_POST['last-result']);
$reason_leaving = cleanInput($_POST['reason-leaving']);

// Child Health Questioning
$vision = cleanInput($_POST['vision']);
$speaking = cleanInput($_POST['speaking']);
$hearing = cleanInput($_POST['hearing']);
$listening = cleanInput($_POST['listening']);

// Handling the file upload for the profile image
$profile_image = $_FILES['profile-image']['name'];
$target_dir = "../upload/";
$target_file = $target_dir . basename($profile_image);
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Validate file type (only allow image files)
$valid_extensions = array("jpg", "jpeg", "png", "gif");

if (in_array($imageFileType, $valid_extensions)) {
    if (move_uploaded_file($_FILES['profile-image']['tmp_name'], $target_file)) {
        echo "Profile image uploaded successfully.";
    } else {
        echo "Error uploading profile image.";
    }
} else {
    echo "Invalid file type. Please upload an image file (JPG, JPEG, PNG, or GIF).";
}

// SQL Query to insert data into the database
$sql = "INSERT INTO admission_form (for_class, name, nationality, religion, gender, dob, place_of_birth, address, languages, father_name, father_cnic, father_qualification, father_occupation, father_mobile, father_office_address, father_office_contact, father_email, mother_name, mother_cnic, mother_qualification, mother_occupation, mother_mobile, mother_office_address, mother_office_contact, mother_email, guardian_relation, guardian_name, guardian_cnic, guardian_qualification, guardian_occupation, guardian_mobile, guardian_office_address, guardian_office_contact, guardian_email, last_school, last_class, last_result, reason_leaving, vision, speaking, hearing, listening, profile_image) 
        VALUES ('$for_class', '$name', '$nationality', '$religion', '$gender', '$dob', '$place_of_birth', '$address', '$languages', '$father_name', '$father_cnic', '$father_qualification', '$father_occupation', '$father_mobile', '$father_office_address', '$father_office_contact', '$father_email', '$mother_name', '$mother_cnic', '$mother_qualification', '$mother_occupation', '$mother_mobile', '$mother_office_address', '$mother_office_contact', '$mother_email', '$guardian_relation', '$guardian_name', '$guardian_cnic', '$guardian_qualification', '$guardian_occupation', '$guardian_mobile', '$guardian_office_address', '$guardian_office_contact', '$guardian_email', '$last_school', '$last_class', '$last_result', '$reason_leaving', '$vision', '$speaking', '$hearing', '$listening', '$profile_image')";

// Execute the query
if (mysqli_query($conn, $sql)) {
    echo "<script>alert(' Admission form submitted successfully.'); window.location.href='../addmition.php';</script>";

} else {
    echo "Error: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
