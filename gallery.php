<?php 
$page_title = "HNS School Gallery";
include "includes/header.php";
?>

<style>
    /* Initially hide all images */
    .gdlr-core-gallery-list {
        opacity: 0;
        transform: translateY(30px);
        /* Slight downward position */
        transition: opacity 2s ease, transform 2s ease;
        /* Smooth transition */
    }

    /* When images come into view, fade in and move up */
    .gdlr-core-gallery-list.show {
        opacity: 1;
        transform: translateY(0);
        /* Original position */
    }

    /* Add a delay for each image */
    .gdlr-core-gallery-list.show:nth-child(1) {
        transition-delay: 0s;
    }

    .gdlr-core-gallery-list.show:nth-child(2) {
        transition-delay: 0.5s;
    }

    .gdlr-core-gallery-list.show:nth-child(3) {
        transition-delay: 1s;
    }

    .gdlr-core-gallery-list.show:nth-child(4) {
        transition-delay: 1.5s;
    }

    /* You can keep adding nth-child for more images */
</style>


            <div class="kingster-page-title-wrap  kingster-style-medium kingster-center-align" style="background-image: url(images/pexels-max-fischer-5212345.jpg);">
                <div class="kingster-header-transparent-substitute"></div>
                <div class="kingster-page-title-overlay"></div>
                <div class="kingster-page-title-container kingster-container">
                    <div class="kingster-page-title-content kingster-item-pdlr">
                        <h1 class="kingster-page-title">Gallery</h1>
                    </div>
                </div>
            </div>
            <div class="kingster-page-wrapper" id="kingster-page-wrapper">
                <div class="gdlr-core-page-builder-body">
                <?php
// Connect to the database
include "connect.php";

// Fetch event data
$sql_events = "SELECT * FROM gallery";
$result_events = $conn->query($sql_events);
?>

<div class="gdlr-core-pbf-wrapper" style="padding: 100px 20px 30px 20px;">
    <div class="gdlr-core-pbf-background-wrap"></div>
    <div class="gdlr-core-pbf-wrapper-content gdlr-core-js">
        <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-pbf-wrapper-full">
            <div class="gdlr-core-pbf-element">
                <?php while ($event = $result_events->fetch_assoc()) { ?>
                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix gdlr-core-center-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr" style="padding-bottom: 60px;">
                        <div class="gdlr-core-title-item-title-wrap clearfix">
                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title" style="text-transform: none;">
                                <?php echo $event['title']; ?>
                            </h3>
                            <p><time datetime="<?php echo $event['date']; ?>" style="color: aqua;">
                                <?php echo date('l, F d, Y', strtotime($event['date'])); ?>
                            </time></p>
                        </div>
                        <span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption">
                            <?php echo $event['caption']; ?>
                        </span>
                    </div>

                    <!-- Fetch related images -->
                    <?php
                    $event_id = $event['id'];
                    $sql_images = "SELECT * FROM gallery_images WHERE gallery_id = $event_id";
                    $result_images = $conn->query($sql_images);
                    ?>

                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-gallery-item gdlr-core-item-pdb clearfix gdlr-core-gallery-item-style-grid">
                            <div class="gdlr-core-gallery-item-holder gdlr-core-js-2 clearfix" data-layout="fitrows">
                                <?php while ($image = $result_images->fetch_assoc()) { ?>
                                    <div class="gdlr-core-item-list gdlr-core-gallery-column gdlr-core-column-15 gdlr-core-item-pdlr gdlr-core-item-mgb">
                                        <div class="gdlr-core-gallery-list gdlr-core-media-image">
                                            <a class="gdlr-core-lightgallery gdlr-core-js" href="admin/images/<?php echo $image['image_path']; ?>" data-lightbox-group="gdlr-core-img-group-1">
                                                <img src="admin/images/<?php echo $image['image_path']; ?>" width="800" height="700" alt="">
                                                <span class="gdlr-core-image-overlay">
                                                    <i class="gdlr-core-image-overlay-icon gdlr-core-size-22 fa fa-search"></i>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
?>
                </div>
            </div>

<?php

include "includes/footer.php";
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const images = document.querySelectorAll('.gdlr-core-gallery-list');

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        // Add class with a delay based on its index
                        setTimeout(() => {
                            entry.target.classList.add('show');
                        }, index * 500); // Adjust the delay as needed (500ms for each image)
                        observer.unobserve(entry.target); // Stop observing once it's shown
                    }
                });
            }, {
                threshold: 0.1
            }); // Trigger when 10% of the image is visible

            images.forEach(image => {
                observer.observe(image); // Observe each image
            });
        });
    </script>
    