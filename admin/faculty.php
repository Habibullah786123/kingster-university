<?php
$page_title = "Faculty page HNS Admin";
include "includes/header.php";
?>
<style>
    /* General container styling */

    .input-group .form-control::placeholder {
        color: #888;
        /* Adjust this to change the placeholder color */
        font-style: italic;
        opacity: 1;
        /* Ensures visibility */
    }

    .mt-5 {
        padding-left: 30px;
        padding-bottom: 30px;
    }
</style>

<div class="container mt-6">
    <div class="container mt-5">
        <h2>Insertion Table</h2>
        <form id="insertionForm" action="php/insert_faculty.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="contact" class="form-label">Contact</label>
                <input type="tel" class="form-control" id="contact" name="contact" required>
            </div>
            <div class="mb-3">
                <label for="position" class="form-label">Position</label>
                <input type="text" class="form-control" id="position" name="position" required>
            </div>
            <div class="mb-3">
                <label for="biography" class="form-label">Biography</label>
                <textarea class="form-control" id="biography" name="biography" rows="3" required></textarea>
            </div>

            <div class="mb-4">
                <h5>Education</h5>
                <div id="educationList">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="education[0][degree]" placeholder="Degree" required>
                        <input type="text" class="form-control" name="education[0][institution]" placeholder="Institution" required>
                        <button class="btn btn-danger removeEducation" type="button">Remove</button>
                    </div>
                </div>
                <button class="btn btn-primary" id="addEducation" type="button">Add Education</button>
            </div>

            <div class="mb-4">
                <h5>Skills</h5>
                <div id="skillsList">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="skills[0][skill_name]" placeholder="Skill Name" required>
                        <input type="number" class="form-control" name="skills[0][percentage]" placeholder="Percentage" min="0" max="100" required>
                        <button class="btn btn-danger removeSkill" type="button">Remove</button>
                    </div>
                </div>
                <button class="btn btn-primary" id="addSkill" type="button">Add Skill</button>
            </div>
            <div class="mb-3">
                <label for="profile_image" class="form-label">Profile Image</label>
                <input type="file" class="form-control" name="profile_image" id="profile_image" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>

        </form>
    </div>

    <?php
    include "connect.php";

    // Fetch all profiles
    $sql = "SELECT * FROM teacher_profiles";
    $result = $conn->query($sql);
    ?>

    <div class="container mt-5">
        <h2>Faculty Members</h2>
        <div class="row">
            <?php while ($profile = $result->fetch_assoc()) { ?>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="images/<?php echo $profile['image_path']; ?>" class="card-img-top" alt="Profile Image" style="height: 300px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $profile['name']; ?></h5>
                            <p class="card-text"><strong>Position:</strong> <?php echo $profile['position']; ?></p>
                            <p class="card-text"><strong>Contact:</strong> <?php echo $profile['contact']; ?></p>
                            <p class="card-text"><strong>Email:</strong> <?php echo $profile['email']; ?></p>
                            <p class="card-text"><strong>Biography:</strong> <?php echo $profile['biography']; ?></p>

                            <!-- Fetch and display education -->
                            <h6>Education</h6>
                            <ul>
                                <?php
                                $eduQuery = "SELECT * FROM education WHERE profile_id = " . $profile['id'];
                                $eduResult = $conn->query($eduQuery);
                                while ($education = $eduResult->fetch_assoc()) {
                                    echo "<li>" . $education['degree'] . " - " . $education['institution'] . "</li>";
                                }
                                ?>
                            </ul>

                            <!-- Fetch and display skills -->
                            <h6>Skills</h6>
                            <ul>
                                <?php
                                $skillQuery = "SELECT * FROM skills WHERE profile_id = " . $profile['id'];
                                $skillResult = $conn->query($skillQuery);
                                while ($skill = $skillResult->fetch_assoc()) {
                                    echo "<li>" . $skill['skill_name'] . " (" . $skill['percentage'] . "%)</li>";
                                }
                                ?>
                            </ul>

                            <!-- Update and Delete buttons -->
                            <div class="d-flex justify-content-between">
                                <form action="php/edit_faculty.php" method="post" style="display: inline;">
                                    <input type="hidden" name="faculty_id" value="<?php echo $profile['id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                                <form action="php/delete_faculty.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this faculty member?');">
                                    <input type="hidden" name="faculty_id" value="<?php echo $profile['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php $conn->close(); ?>

</div>
<script>
    $(document).ready(function() {
        let educationIndex = 1; // Start from 1 since the initial education fields have index 0
        let skillsIndex = 1; // Start from 1 since the initial skill fields have index 0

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

        // Event delegation for removing dynamically added education fields
        $(document).on('click', '.removeEducation', function() {
            $(this).parent().remove();
        });

        // Event delegation for removing dynamically added skills fields
        $(document).on('click', '.removeSkill', function() {
            $(this).parent().remove();
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<?php
include "includes/footer.php";
?>