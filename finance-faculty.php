<?php
$page_title = "HNS School Faculty";
include "includes/header.php";
?>



<div class="kingster-page-title-wrap  kingster-style-medium kingster-left-align" style="background-image: url(images/page-title-background.jpg);">
    <div class="kingster-header-transparent-substitute"></div>
    <div class="kingster-page-title-overlay"></div>
    <div class="kingster-page-title-container kingster-container">
        <div class="kingster-page-title-content kingster-item-pdlr">
            <h1 class="kingster-page-title">Finance Faculty</h1>
        </div>
    </div>
</div>
<div class="kingster-breadcrumbs">
    <div class="kingster-breadcrumbs-container kingster-container">
        <div class="kingster-breadcrumbs-item kingster-item-pdlr"> <span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to Kingster." href="index.php" class="home"><span property="name">Home</span></a>
                <meta property="position" content="1">
            </span>&gt;<span property="itemListElement" typeof="ListItem"><span property="name">Faculty</span>
                <meta property="position" content="4">
            </span>
        </div>
    </div>
</div>
<div class="kingster-page-wrapper" id="kingster-page-wrapper">
    <div class="gdlr-core-page-builder-body">
        <div class="gdlr-core-pbf-sidebar-wrapper ">
            <div class="gdlr-core-pbf-sidebar-container gdlr-core-line-height-0 clearfix gdlr-core-js gdlr-core-container">
                <div class="gdlr-core-pbf-sidebar-content  gdlr-core-column-41 gdlr-core-pbf-sidebar-padding gdlr-core-line-height gdlr-core-column-extend-left" style="padding: 40px 0px 0px 0px;">
                    <div class="gdlr-core-pbf-sidebar-content-inner" data-skin="Personnel">
                        <div class="gdlr-core-pbf-element">
                            <div class="gdlr-core-personnel-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-personnel-item-style-medium gdlr-core-personnel-style-medium">
                                <?php
                                include "connect.php"; // Include your database connection

                                // Fetch faculty data from the database
                                $sql = "SELECT tp.*, e.degree, e.institution FROM teacher_profiles tp LEFT JOIN education e ON tp.id = e.profile_id";
                                $result = $conn->query($sql);

                                $facultyData = []; // To store faculty profiles along with their education

                                if ($result->num_rows > 0) {
                                    // Loop through each record
                                    while ($faculty = $result->fetch_assoc()) {
                                        $profile_id = $faculty['id'];
                                        if (!isset($facultyData[$profile_id])) {
                                            $facultyData[$profile_id] = [
                                                'id' => htmlspecialchars($faculty['id']),
                                                'image_path' => htmlspecialchars($faculty['image_path']),
                                                'name' => htmlspecialchars($faculty['name']),
                                                'position' => htmlspecialchars($faculty['position']),
                                                'email' => htmlspecialchars($faculty['email']),
                                                'contact' => htmlspecialchars($faculty['contact']),
                                                'education' => []
                                            ];
                                        }

                                        // Store each education record in the corresponding profile
                                        if (!empty($faculty['degree']) && !empty($faculty['institution'])) {
                                            $facultyData[$profile_id]['education'][] = htmlspecialchars($faculty['degree']) . " from " . htmlspecialchars($faculty['institution']);
                                        }
                                    }

                                    // Display faculty profiles
                                    foreach ($facultyData as $faculty) {
                                        $image_path = $faculty['image_path'];
                                        $name = $faculty['name'];
                                        $position = $faculty['position'];
                                        $email = $faculty['email'];
                                        $contact = $faculty['contact'];
                                        $educationList = implode('<br>', $faculty['education']); // Join education records
                                        $id = $faculty['id']; // Correctly fetching the profile ID

                                        echo '<div class="gdlr-core-personnel-list-column gdlr-core-column-60 gdlr-core-column-first gdlr-core-item-pdlr">';
                                        echo '    <div class="gdlr-core-personnel-list clearfix">';
                                        echo '        <div class="gdlr-core-personnel-list-image gdlr-core-media-image gdlr-core-opacity-on-hover gdlr-core-zoom-on-hover">';
                                        echo '            <a href="#"><img src="admin/images/' . $image_path . '" alt="" width="500" height="500" title="personnel-1" /></a>';
                                        echo '        </div>';
                                        echo '        <div class="gdlr-core-personnel-list-content-wrap">';
                                        echo '            <h3 class="gdlr-core-personnel-list-title">' . $name . '</h3>';
                                        echo '            <div class="gdlr-core-personnel-list-position">' . $position . '</div>';
                                        echo '            <div class="gdlr-core-personnel-info">';
                                        echo '                <div class="kingster-personnel-info-list kingster-type-email"><i class="kingster-personnel-info-list-icon fa fa-envelope-open"></i>' . $email . '</div>';
                                        echo '                <div class="kingster-personnel-info-list kingster-type-phone"><i class="kingster-personnel-info-list-icon fa fa-phone"></i>' . $contact . '</div>';
                                        echo '            </div>';
                                        echo '            <div class="gdlr-core-personnel-list-content">';
                                        echo '                <p>' . $educationList . '</p>'; // Displaying education
                                        echo '            </div>';
                                ?>
                                        <!-- The ID is now correctly set for each faculty -->
                                        <form method="POST" action="single_instructor.php">
                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                            <button type="submit" class="gdlr-core-personnel-list-button gdlr-core-button">More Detail</button>
                                        </form>
                                <?php
                                        echo '        </div>';
                                        echo '    </div>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo "No faculty records found.";
                                }

                                // Close the database connection
                                $conn->close();
                                ?>


                            </div>
                        </div>
                    </div>
                </div>
                <div class="gdlr-core-pbf-sidebar-right gdlr-core-column-extend-right  kingster-sidebar-area gdlr-core-column-20 gdlr-core-pbf-sidebar-padding  gdlr-core-line-height" style="padding: 40px 0px 30px 0px;">
                    <div class="gdlr-core-sidebar-item gdlr-core-item-pdlr">
                       
                        <div id="text-21" class="widget widget_text kingster-widget">
                            <div class="textwidget">
                                <div class="gdlr-core-widget-box-shortcode " style="color: #ffffff ;padding: 30px 45px;background-color: #192f59 ;">
                                    <div class="gdlr-core-widget-box-shortcode-content">
                                        </p>
                                        <h3 style="font-size: 20px; color: #fff; margin-bottom: 25px;">School Contact Info</h3>
                                        <p><span style="color: #3db166; font-size: 16px; font-weight: 600;">HNS School System</span>
                                            <br /> <span style="font-size: 15px;"><br /> E122, Main Abdul Hasan Isphahani RD<br /> Block 7 Gulshan-e- IQbal ,Karachi</span>
                                        </p>
                                        <p><span style="font-size: 15px;">+92 328 9219914<br /> Info@hnseducationhub.com <br /> </span></p>
                                        <p><span style="font-size: 16px; color: #3db166;">Mon &#8211; Fri 8:00A.M. &#8211; 2:00P.M.</span></p> <span class="gdlr-core-space-shortcode" style="margin-top: 40px ;"></span>
                                        <h3 style="font-size: 20px; color: #fff; margin-bottom: 15px;">Social Info</h3>
                                        <div class="gdlr-core-social-network-item gdlr-core-item-pdb  gdlr-core-none-align" style="padding-bottom: 0px ;">
                                            <a href="https://www.facebook.com/afssofficial?mibextid=ZbWKwL" target="_blank" class="gdlr-core-social-network-icon" title="facebook" style="color: #3db166 ;"><i class="fa fa-facebook"></i></a>
                                            <a href="mailto:Info@hnseducationhub.com" class="gdlr-core-social-network-icon" title="google-plus" style="color: #3db166 ;"><i class="fa fa-google-plus"></i></a>
                                            <a href="https://youtube.com/@afssgulshancampus?si=E-qor54G2IfmkqA4" target="_blank" class="gdlr-core-social-network-icon" title="skype" style="color: #3db166 ;"><i class="fa fa-youtube"></i></a>
                                            <a href="https://www.instagram.com/hnsschoolsystem?igsh=YzljYTk1ODg3Zg==" target="_blank" class="gdlr-core-social-network-icon" title="instagram" style="color: #3db166 ;"><i class="fa fa-instagram"></i></a>
                                        </div> <span class="gdlr-core-space-shortcode" style="margin-top: 40px ;"></span> <a class="gdlr-core-button gdlr-core-button-shortcode  gdlr-core-button-gradient gdlr-core-button-no-border" href="#" style="padding: 16px 27px 18px;margin-right: 20px;border-radius: 2px;-moz-border-radius: 2px;-webkit-border-radius: 2px;"><span class="gdlr-core-content">Student Resources</span></a>
                                        <p>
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