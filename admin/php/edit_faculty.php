

<?php
include "header.php";
// Fetch existing faculty data (assumes you have the faculty_id passed in the URL)
include "connect.php";

if (isset($_POST['faculty_id']) && is_numeric($_POST['faculty_id'])) {
    $faculty_id = intval($_POST['faculty_id']); // Convert to integer for safety

$sql = "SELECT * FROM teacher_profiles WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $faculty = $result->fetch_assoc();
} else {
    die("Faculty not found.");
}

// Fetch existing education and skills
$education = [];
$skills = [];

$sqlEdu = "SELECT * FROM education WHERE profile_id = ?";
$stmtEdu = $conn->prepare($sqlEdu);
$stmtEdu->bind_param("i", $faculty_id);
$stmtEdu->execute();
$resultEdu = $stmtEdu->get_result();
while ($row = $resultEdu->fetch_assoc()) {
    $education[] = $row;
}

$sqlSkill = "SELECT * FROM skills WHERE profile_id = ?";
$stmtSkill = $conn->prepare($sqlSkill);
$stmtSkill->bind_param("i", $faculty_id);
$stmtSkill->execute();
$resultSkill = $stmtSkill->get_result();
while ($row = $resultSkill->fetch_assoc()) {
    $skills[] = $row;
}
} else {
    echo "Invalid event ID.";
    exit;
}
$stmt->close();
$conn->close();
?>

<div class="container mt-5">
    <h2>Edit Faculty Profile</h2>
    <form id="editForm" action="update_faculty.php?id=<?php echo $faculty_id; ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($faculty['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($faculty['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Contact</label>
            <input type="tel" class="form-control" id="contact" name="contact" value="<?php echo htmlspecialchars($faculty['contact']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="position" class="form-label">Position</label>
            <input type="text" class="form-control" id="position" name="position" value="<?php echo htmlspecialchars($faculty['position']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="biography" class="form-label">Biography</label>
            <textarea class="form-control" id="biography" name="biography" rows="3" required><?php echo htmlspecialchars($faculty['biography']); ?></textarea>
        </div>

        <div class="mb-4">
            <h5>Education</h5>
            <div id="educationList">
                <?php foreach ($education as $index => $edu): ?>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="education[<?php echo $index; ?>][degree]" value="<?php echo htmlspecialchars($edu['degree']); ?>" placeholder="Degree" required>
                        <input type="text" class="form-control" name="education[<?php echo $index; ?>][institution]" value="<?php echo htmlspecialchars($edu['institution']); ?>" placeholder="Institution" required>
                        <button class="btn btn-danger removeEducation" type="button">Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-primary" id="addEducation" type="button">Add Education</button>
        </div>

        <div class="mb-4">
            <h5>Skills</h5>
            <div id="skillsList">
                <?php foreach ($skills as $index => $skill): ?>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="skills[<?php echo $index; ?>][skill_name]" value="<?php echo htmlspecialchars($skill['skill_name']); ?>" placeholder="Skill Name" required>
                        <input type="number" class="form-control" name="skills[<?php echo $index; ?>][percentage]" value="<?php echo htmlspecialchars($skill['percentage']); ?>" placeholder="Percentage" min="0" max="100" required>
                        <button class="btn btn-danger removeSkill" type="button">Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-primary" id="addSkill" type="button">Add Skill</button>
        </div>
        <div class="mb-3">
            <label for="current_image" class="form-label">Current Profile Image</label>
            <div>
                <img src="../images/<?php echo htmlspecialchars($faculty['image_path']); ?>" alt="Current Profile Image" style="height: 200px; object-fit: cover; margin-bottom: 10px;">
            </div>
            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($faculty['image_path']); ?>">
            
            <label for="profile_image" class="form-label">Upload New Image (optional)</label>
            <input type="file" class="form-control" name="profile_image" id="profile_image" accept="image/*">
            <small class="form-text text-muted">Leave blank if you do not want to change the image.</small>
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="../faculty.php" class="btn btn-secondary" >Cancel</a>
    </form>
</div>

<?php
include "footer.php";
?>
        
<script>
    $(document).ready(function() {
        let educationIndex = <?php echo count($education); ?>; // Start index after existing items
        let skillsIndex = <?php echo count($skills); ?>; // Start index after existing items

        $('#addEducation').click(function() {
            $('#educationList').append(`
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="education[${educationIndex}][degree]" placeholder="Degree" required>
                    <input type="text" class="form-control" name="education[${educationIndex}][institution]" placeholder="Institution" required>
                    <button class="btn btn-danger removeEducation" type="button">Remove</button>
                </div>
            `);
            educationIndex++; // Increment index for next addition
        });

        $('#addSkill').click(function() {
            $('#skillsList').append(`
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="skills[${skillsIndex}][skill_name]" placeholder="Skill Name" required>
                    <input type="number" class="form-control" name="skills[${skillsIndex}][percentage]" placeholder="Percentage" min="0" max="100" required>
                    <button class="btn btn-danger removeSkill" type="button">Remove</button>
                </div>
            `);
            skillsIndex++; // Increment index for next addition
        });

        $(document).on('click', '.removeEducation', function() {
            $(this).parent().remove();
        });

        $(document).on('click', '.removeSkill', function() {
            $(this).parent().remove();
        });
    });
</script>
