<?php
$page_title = "HNS School admission";
include "includes/header.php";
?>
<link rel="stylesheet" href="admin/css/style.css">
<style>

   
    .form-group-tables{
        color: red;
    }
    /* Animate the container on scroll */
/* Animate the container on scroll */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.containers {
    max-width: 60%;
    margin-top: 30px;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); /* Box-shadow */
    opacity: 0; /* Initially hidden */
    transform: translateY(20px); /* Start from below */
    transition: all 1s ease-out; /* Smooth animation */
}

.containers.visible {
    animation: fadeInUp 1s ease-out forwards;
    opacity: 1;
    transform: translateY(0);
}

</style>
<?php
// Database connection
include "connect.php";

// Fetch the current admission status from the database
$sql = "SELECT status, start_date FROM admission_status LIMIT 1";
$result = $conn->query($sql);

// Check if the query was successful and has rows
if ($result && $result->num_rows > 0) {
    $status_info = $result->fetch_assoc();
    $current_status = $status_info['status']; // Fetch the status
    $start = $status_info['start_date']; // Fetch the start date

    // Format the start date to display only the day and month
    $formatted_start = date('jS F Y', strtotime($start)); // e.g., "1st January"

    // Check if the status is active or not
    if ($current_status !== 'active') {
        // If the status is not active, display an alert and redirect to apply.php
        echo "<script>
            alert('Admission is closed. Admission will open on $formatted_start.');
            window.location.href = 'apply.php';
        </script>";
        exit(); // Prevent further execution if admission is closed
    }
} else {
    echo "No status found."; // Handle the case when no status is found
}

$conn->close(); // Close the connection
?>


<div class="container mt-6 containers">
    <div class="container mt-5 container">
        <h3 class="text-center">Admission Form</h3>
        <form enctype="multipart/form-data" method="POST" action="php/addmition.php">
            <!-- Student Information Section -->
            <h4>Student Information:</h4>
            <div class="form-group">
                <label for="for-class">For Class: <span class="form-group-tables">*</span></label>
                <select id="for-class" name="for-class" class="form-control" required>
                    <option value="" disabled selected>Select Class</option>
                    <option value="Early Year Program">Early Year Program</option>
                    <option value="Class 1">Class 1</option>
                    <option value="Class 2">Class 2</option>
                    <option value="Class 3">Class 3</option>
                    <option value="Class 4">Class 4</option>
                    <option value="Class 5">Class 5</option>
                    <option value="Class 6">Class 6</option>
                    <option value="Class 7">Class 7</option>
                    <option value="Class 8">Class 8</option>
                    <option value="O Level">O Level (3 years)</option>
                    <option value="Matric">Matric (2 years)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="name">Name (as per birth certificate): <span class="form-group-tables">*</span></label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="nationality">Nationality:<span class="form-group-tables">*</span></label>
                <input type="text" id="nationality" name="nationality" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="religion">Religion:<span class="form-group-tables">*</span></label>
                <input type="text" id="religion" name="religion" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender:<span class="form-group-tables">*</span></label>
                <input type="text" id="gender" name="gender" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth:<span class="form-group-tables">*</span></label>
                <input type="date" id="dob" name="dob" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="place-of-birth">Place of Birth:<span class="form-group-tables">*</span></label>
                <input type="text" id="place-of-birth" name="place-of-birth" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="address">Address:<span class="form-group-tables">*</span></label>
                <input type="text" id="address" name="address" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="languages">Spoken Language(s) at home:</label>
                <input type="text" id="languages" name="languages" class="form-control" >
            </div>

            <!-- Parental Information Section -->
            <h4>Father's Information:</h4>

            <!-- Father's Information -->
            <div class="form-group">
                <label for="father-name">Father's Name:<span class="form-group-tables">*</span></label>
                <input type="text" id="father-name" name="father-name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="father-cnic">CNIC:<span class="form-group-tables">*</span></label>
                <input type="text" id="father-cnic" name="father-cnic" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="father-qualification">Qualification:<span class="form-group-tables">*</span></label>
                <input type="text" id="father-qualification" name="father-qualification" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="father-occupation">Occupation:<span class="form-group-tables">*</span></label>
                <input type="text" id="father-occupation" name="father-occupation" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="father-mobile">Mobile No.:<span class="form-group-tables">*</span></label>
                <input type="tel" id="father-mobile" name="father-mobile" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="father-office-address">Office Address:</label>
                <input type="text" id="father-office-address" name="father-office-address" class="form-control" >
            </div>

            <div class="form-group">
                <label for="father-office-contact">Office Contact No.:</label>
                <input type="tel" id="father-office-contact" name="father-office-contact" class="form-control" >
            </div>

            <div class="form-group">
                <label for="father-email">Email:<span class="form-group-tables">*</span></label>
                <input type="email" id="father-email" name="father-email" class="form-control" required>
            </div>

            <h4>Mother's Information:</h4>
            <!-- Mother's Information -->
            <div class="form-group">
                <label for="mother-name">Mother's Name:<span class="form-group-tables">*</span></label>
                <input type="text" id="mother-name" name="mother-name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mother-cnic">CNIC:<span class="form-group-tables">*</span></label>
                <input type="text" id="mother-cnic" name="mother-cnic" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mother-qualification">Qualification:<span class="form-group-tables">*</span></label>
                <input type="text" id="mother-qualification" name="mother-qualification" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mother-occupation">Occupation:<span class="form-group-tables">*</span></label>
                <input type="text" id="mother-occupation" name="mother-occupation" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mother-mobile">Mobile No.:<span class="form-group-tables">*</span></label>
                <input type="tel" id="mother-mobile" name="mother-mobile" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mother-office-address">Office Address:</label>
                <input type="text" id="mother-office-address" name="mother-office-address" class="form-control" >
            </div>

            <div class="form-group">
                <label for="mother-office-contact">Office Contact No.:</label>
                <input type="tel" id="mother-office-contact" name="mother-office-contact" class="form-control" >
            </div>

            <div class="form-group">
                <label for="mother-email">Email:</label>
                <input type="email" id="mother-email" name="mother-email" class="form-control" >
            </div>

            <!-- Guardian's Information Section -->
            <h4>Guardian's Information:</h4>

            <div class="form-group">
                <label for="guardian-relation">Relation to Guardian:<span class="form-group-tables">*</span></label>
                <select id="guardian-relation" name="guardian-relation" class="form-control" required>
                    <option value="" disabled selected>Select Relation</option>
                    <option value="father">Father</option>
                    <option value="mother">Mother</option>
                    <option value="brother">Brother</option>
                    <option value="uncle">Uncle</option>
                </select>
            </div>

            <div id="guardian-info" class="guardian-info">
                <div class="form-group">
                    <label for="guardian-name">Guardian's Name:<span class="form-group-tables">*</span></label>
                    <input type="text" id="guardian-name" name="guardian-name" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-cnic">CNIC:<span class="form-group-tables">*</span></label>
                    <input type="text" id="guardian-cnic" name="guardian-cnic" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-qualification">Qualification:<span class="form-group-tables">*</span></label>
                    <input type="text" id="guardian-qualification" name="guardian-qualification" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-occupation">Occupation:<span class="form-group-tables">*</span></label>
                    <input type="text" id="guardian-occupation" name="guardian-occupation" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-address">Address:</label>
                    <input type="text" id="guardian-address" name="guardian-address" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-mobile">Mobile No.:<span class="form-group-tables">*</span></label>
                    <input type="tel" id="guardian-mobile" name="guardian-mobile" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-office-contact">Office Contact No.:</label>
                    <input type="tel" id="guardian-office-contact" name="guardian-office-contact" class="form-control">
                </div>

                <div class="form-group">
                    <label for="guardian-email">Email:</label>
                    <input type="email" id="guardian-email" name="guardian-email" class="form-control">
                </div>
            </div>

            <!-- Last School Information Section -->
            <h4>Last School Information:</h4>

            <div class="form-group">
                <label for="last-school">Name of last school:<span class="form-group-tables">*</span></label>
                <input type="text" id="last-school" name="last-school" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="last-class">Class last attended:<span class="form-group-tables">*</span></label>
                <input type="text" id="last-class" name="last-class" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="last-result">Last Result:<span class="form-group-tables">*</span></label>
                <input type="text" id="last-result" name="last-result" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="reason-leaving">Reason for leaving the last school:<span class="form-group-tables">*</span></label>
                <input type="text" id="reason-leaving" name="reason-leaving" class="form-control" required>
            </div>

            <!-- Child Health Questioning Section -->
            <h4>Child Health Questioning:</h4>

            <div class="form-group">
                <label>1. Does your child have any difficulty with vision? <span class="form-group-tables">*</span></label>
                <div class="options">
                    <label><input type="radio" name="vision" value="yes" required>Yes</label>
                    <label><input type="radio" name="vision" value="no" required>No</label>
                </div>
            </div>

            <div class="form-group">
                <label>2. Does your child have any difficulty with speaking?<span class="form-group-tables">*</span></label>
                <div class="options">
                    <label><input type="radio" name="speaking" value="yes" required>Yes</label>
                    <label><input type="radio" name="speaking" value="no" required>No</label>
                </div>
            </div>

            <div class="form-group">
                <label>3. Does your child have any difficulty with hearing?<span class="form-group-tables">*</span></label>
                <div class="options">
                    <label><input type="radio" name="hearing" value="yes" required>Yes</label>
                    <label><input type="radio" name="hearing" value="no" required>No</label>
                </div>
            </div>

            <div class="form-group">
                <label>4. Does your child have any difficulty with listening?<span class="form-group-tables">*</span></label>
                <div class="options">
                    <label><input type="radio" name="listening" value="yes" required>Yes</label>
                    <label><input type="radio" name="listening" value="no" required>No</label>
                </div>
            </div>

            <div class="form-group">
                <label for="profile-image">Profile Image:<span class="form-group-tables">*</span></label>
                <input type="file" id="profile-image" name="profile-image" class="form-control" accept="image/*" required>
            </div>

            <!-- Submit Button -->
            <div class="submit-section text-center">
                <input type="submit" value="Submit" class="btn btn-primary">
            </div>
        </form>
    </div>
</div>





<?php

include "includes/footer.php";
?>
<script>
    $(document).ready(function() {
        
        // Handle Guardian's Information visibility
        $('#guardian-relation').on('change', function() {
            const selectedRelation = $(this).val();
            if (selectedRelation === "father" || selectedRelation === "mother") {
                $('#guardian-info input').val(''); // Clear guardian info fields
                $('#guardian-info input').prop('disabled', true); // Disable guardian info fields
            } else {
                $('#guardian-info input').prop('disabled', false); // Enable guardian info fields
            }
        });
    });
</script>
<script>
    // Function to check if the container is in the viewport
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top < window.innerHeight && rect.bottom >= 0
        );
    }

    // Function to add the 'visible' class when the element is in the viewport
    function handleScroll() {
        const container = document.querySelector('.containers');
        if (isInViewport(container)) {
            container.classList.add('visible');
        }
    }

    // Attach scroll event listener
    window.addEventListener('scroll', handleScroll);

    // Check visibility on load (in case it's already in view)
    window.onload = handleScroll;
</script>

