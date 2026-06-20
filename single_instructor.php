<?php  
$page_title = "HNS School Single faculty Member Data";
include "includes/header.php";
?>



<?php
include "connect.php"; // Database connection

if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $profile_id = intval($_POST['id']); // Sanitize input

    // Fetch profile based on ID
    $stmt = $conn->prepare("
        SELECT * FROM teacher_profiles 
        WHERE id = ?
    ");
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    $profileResult = $stmt->get_result();

    if ($profileResult->num_rows > 0) {
        $profile = $profileResult->fetch_assoc();

        // Extract profile information
        $name = $profile['name'];
        $email = $profile['email'];
        $contact = $profile['contact'];
        $position = $profile['position'];
        $biography = $profile['biography'];
        $image_path = $profile['image_path'];
    } else {
        echo "Profile not found.";
        exit;
    }
    $stmt->close();

    // Fetch education details
    $education_stmt = $conn->prepare("
        SELECT degree, institution FROM education 
        WHERE profile_id = ?
    ");
    $education_stmt->bind_param("i", $profile_id);
    $education_stmt->execute();
    $educationResult = $education_stmt->get_result();

    // Fetch skills details
    $skills_stmt = $conn->prepare("
        SELECT skill_name, percentage FROM skills 
        WHERE profile_id = ?
    ");
    $skills_stmt->bind_param("i", $profile_id);
    $skills_stmt->execute();
    $skillsResult = $skills_stmt->get_result();

} else {
    echo "No valid profile ID provided.";
    exit;
}
?>

<!-- HTML Template -->
<div class="kingster-page-wrapper" id="kingster-page-wrapper">
    <div class="gdlr-core-page-builder-body">
        <div class="gdlr-core-pbf-wrapper" style="padding: 70px 0px 40px 0px;">
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <!-- Column 1: Image and Contact Info -->
                    <div class="gdlr-core-pbf-column gdlr-core-column-20 gdlr-core-column-first">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-image-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-center-align">
                                        <div class="gdlr-core-image-item-wrap gdlr-core-media-image gdlr-core-image-item-style-rectangle" style="border-width: 0px;">
                                            <a class="gdlr-core-lightgallery gdlr-core-js" href="admin/images/<?php echo $image_path; ?>"><img src="admin/images/<?php echo $image_path; ?>" width="500" height="450" alt="<?php echo $name; ?>" /><span class="gdlr-core-image-overlay"><i class="gdlr-core-image-overlay-icon gdlr-core-size-22 fa fa-search"></i></span></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-personnel-info-item gdlr-core-item-pdb gdlr-core-item-pdlr clearfix" style="padding-bottom: 17px;">
                                        <div class="gdlr-core-personnel-info-item-list-wrap">
                                            <div class="kingster-personnel-info-list kingster-type-email"><i class="kingster-personnel-info-list-icon fa fa-envelope-open"></i><?php echo $email; ?></div>
                                            <div class="kingster-personnel-info-list kingster-type-phone"><i class="kingster-personnel-info-list-icon fa fa-phone"></i><?php echo $contact; ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Profile Details -->
                    <div class="gdlr-core-pbf-column gdlr-core-column-40">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js" style="margin: 0px 0px 20px 0px;padding: 0px;">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js">
                                
                                <!-- Profile Title -->
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix gdlr-core-left-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title" style="font-size: 34px;font-weight: 700;letter-spacing: 0px;text-transform: none;color: #161616;"><?php echo $name; ?></h3>
                                        </div>
                                        <span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption" style="font-size: 20px;color: #6c6c6c;"><?php echo $position; ?></span>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-divider-item gdlr-core-divider-item-normal gdlr-core-item-pdlr gdlr-core-center-align" style="margin-bottom: 55px;">
                                        <div class="gdlr-core-divider-line gdlr-core-skin-divider" style="border-color: #3db166;border-bottom-width: 3px;"></div>
                                    </div>
                                </div>

                                <!-- Biography Section -->
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix gdlr-core-left-align gdlr-core-title-item-caption-top gdlr-core-item-pdlr">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title" style="font-size: 20px;font-weight: 600;color: #464646;">Biography</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-text-box-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-left-align" style="padding-bottom: 20px;">
                                        <div class="gdlr-core-text-box-item-content" style="font-size: 17px;">
                                            <p><?php echo nl2br($biography); ?></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-divider-item gdlr-core-divider-item-normal gdlr-core-item-pdlr gdlr-core-center-align" style="margin-bottom: 55px;">
                                        <div class="gdlr-core-divider-line gdlr-core-skin-divider" style="border-color: #3db166;border-bottom-width: 3px;"></div>
                                    </div>
                                </div>
                                <!-- Education Section -->
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix gdlr-core-left-align gdlr-core-title-item-caption-top gdlr-core-item-pdlr">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title" style="font-size: 20px;font-weight: 600;color: #464646;">Education</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-icon-list-item gdlr-core-item-pdlr gdlr-core-item-pdb clearfix">
                                        <ul>
                                            <?php while ($education = $educationResult->fetch_assoc()) : ?>
                                                <li class="gdlr-core-skin-divider" style="margin-bottom: 13px;">
                                                    <span class="gdlr-core-icon-list-icon-wrap" style="margin-top: 4px;"><i class="gdlr-core-icon-list-icon fa fa-dot-circle-o" style="color: #6b6b6b;font-size: 16px;"></i></span>
                                                    <div class="gdlr-core-icon-list-content-wrap">
                                                        <span class="gdlr-core-icon-list-content" style="font-size: 17px;"><?php echo $education['degree']; ?>, <?php echo $education['institution']; ?></span>
                                                    </div>
                                                </li>
                                            <?php endwhile; ?>
                                        </ul>
                                    </div>
                                </div>

                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-divider-item gdlr-core-divider-item-normal gdlr-core-item-pdlr gdlr-core-center-align" style="margin-bottom: 55px;">
                                        <div class="gdlr-core-divider-line gdlr-core-skin-divider" style="border-color: #3db166;border-bottom-width: 3px;"></div>
                                    </div>
                                </div>
                                <!-- Skills Section -->
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix gdlr-core-left-align gdlr-core-title-item-caption-top gdlr-core-item-pdlr">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title" style="font-size: 20px;font-weight: 600;color: #464646;">Skills</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-skill-bar-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-size-small gdlr-core-type-rectangle">
                                        <?php while ($skill = $skillsResult->fetch_assoc()) : ?>
                                            <div class="gdlr-core-skill-bar">
                                                <div class="gdlr-core-skill-bar-head gdlr-core-title-font">
                                                    <span class="gdlr-core-skill-bar-title"><?php echo $skill['skill_name']; ?></span><span class="gdlr-core-skill-bar-right"><?php echo $skill['percentage']; ?>%</span>
                                                </div>
                                                <div class="gdlr-core-skill-bar-progress">
                                                    <div class="gdlr-core-skill-bar-filled gdlr-core-js" data-width="<?php echo $skill['percentage']; ?>"></div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



    <?php 
    include "includes/footer.php";
    ?>