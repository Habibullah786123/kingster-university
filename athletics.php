<?php
$page_title = "HNS School Athletics";
include "includes/header.php";
?>

<!-- Add Bootstrap CSS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .container-mts {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #fff;
    }

    h2 {
        font-size: 24px;
        margin-bottom: 15px;
    }

    .carousel-inner img {
        height: 450px;
        object-fit: cover;
        width: 100%;
        border-radius: 10px;
    }

    p {
        font-size: 16px;
        color: #333;
    }

    .carousel {
        margin-top: 15px;
        margin-bottom: 15px;
    }

    .btn {
        margin-right: 10px;
    }
</style>

<div class="kingster-page-title-wrap  kingster-style-custom kingster-left-align" style="background-image: url(images/pexels-goumbik-296301.jpg) ;">
    <div class="kingster-header-transparent-substitute"></div>
    <div class="kingster-page-title-overlay"></div>
    <div class="kingster-page-title-bottom-gradient"></div>
    <div class="kingster-page-title-container kingster-container">
        <div class="kingster-page-title-content kingster-item-pdlr" style="padding-top: 300px ;padding-bottom: 50px ;">
            <h1 class="kingster-page-title" style="text-align:left">Athletics</h1>
        </div>
    </div>
</div>

<div class="kingster-breadcrumbs">
    <div class="kingster-breadcrumbs-container kingster-container">
        <div class="kingster-breadcrumbs-item kingster-item-pdlr">
            <span property="itemListElement" typeof="ListItem">
                <a property="item" typeof="WebPage" title="Go to Kingster." href="index.html" class="home">
                    <span property="name">Home</span>
                </a>
                <meta property="position" content="1">
            </span>&gt;
            <span property="itemListElement" typeof="ListItem">
                <span property="name">Athletics</span>
                <meta property="position" content="2">
            </span>
        </div>
    </div>
</div>

<div class="kingster-page-wrapper" id="kingster-page-wrapper">
    <div class="gdlr-core-page-builder-body">
        <div class="gdlr-core-pbf-wrapper " style="padding: 0px 0px 0px 0px;">
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-divider-item gdlr-core-divider-item-normal gdlr-core-item-pdlr gdlr-core-left-align" style="margin-bottom: 25px ;">
                            <div class="gdlr-core-divider-container" style="max-width: 305px ;">
                                <div class="gdlr-core-divider-line gdlr-core-skin-divider" style="border-color: #3db166 ;border-bottom-width: 4px ;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="gdlr-core-pbf-sidebar-content gdlr-core-column-40 gdlr-core-pbf-sidebar-padding gdlr-core-line-height gdlr-core-column-extend-left" style="padding: 60px 10px 30px 0px; width: 100%;">
                        <div class="gdlr-core-pbf-background-wrap" style="background-color: #f7f7f7 ;"></div>
                        <div class="gdlr-core-pbf-sidebar-content-inner">
                            <div class="gdlr-core-pbf-element">
                                <div class="gdlr-core-blog-item gdlr-core-item-pdb clearfix  gdlr-core-style-blog-full-with-frame" style="padding-bottom: 40px ;">
                                    <div class="gdlr-core-blog-item-holder gdlr-core-js-2 clearfix" data-layout="fitrows">

                                        <?php
                                        // view_gallery.php

                                        // Database connection
                                        include "connect.php";

                                        // Fetch athletics data
                                        $sql_events = "SELECT * FROM athletics";
                                        $result_events = $conn->query($sql_events);

                                        while ($event = $result_events->fetch_assoc()) {
                                            echo "<div class='container-mts mt-5'>";

                                            // Fetch associated images
                                            $event_id = $event['id'];
                                            $sql_images = "SELECT * FROM athletics_images WHERE athletics_id = $event_id";
                                            $result_images = $conn->query($sql_images);

                                            if ($result_images->num_rows > 0) {
                                                echo "<div id='carousel-" . $event_id . "' class='carousel slide' data-ride='carousel'>";
                                                echo "<div class='carousel-inner'>";

                                                $active = true;
                                                while ($image = $result_images->fetch_assoc()) {
                                                    echo "<div class='carousel-item " . ($active ? 'active' : '') . "'>";
                                                    echo "<img src='admin/images/" . htmlspecialchars($image['image_path']) . "' class='img-fluid' alt='Athletics Image'>";
                                                    echo "</div>";
                                                    $active = false;
                                                }

                                                echo "</div>"; // End of carousel-inner

                                                // Carousel controls
                                                echo "<a class='carousel-control-prev' href='#carousel-" . $event_id . "' role='button' data-slide='prev'>";
                                                echo "<span class='carousel-control-prev-icon' aria-hidden='true'></span>";
                                                echo "<span class='sr-only'>Previous</span>";
                                                echo "</a>";

                                                echo "<a class='carousel-control-next' href='#carousel-" . $event_id . "' role='button' data-slide='next'>";
                                                echo "<span class='carousel-control-next-icon' aria-hidden='true'></span>";
                                                echo "<span class='sr-only'>Next</span>";
                                                echo "</a>";
                                                echo "</div>"; // End of carousel
                                            }

                                            // Display title and date after the images
                                            echo "<h2>" . htmlspecialchars($event['title']) . "</h2>";
                                            echo "<p><strong>Date:</strong> " . date('l, F d, Y', strtotime($event['date'])) . "</p>";

                                            // Limit the description to 200 words and add "..."
                                            $description = htmlspecialchars($event['description']);
                                            $word_limit = 40; // Adjust the word limit
                                            $words = explode(' ', $description);
                                            if (count($words) > $word_limit) {
                                                $description = implode(' ', array_slice($words, 0, $word_limit)) . "...";
                                            }
                                            echo "<p>" . nl2br($description) . "</p>"; // Print description with line breaks

                                            // Add Update and Delete buttons
                                            echo "<div class='mt-3'>";
                                            echo "<a class='gdlr-core-excerpt-read-more gdlr-core-button gdlr-core-rectangle' href='single_athletics.php?id=$event_id'>Read More</a>";
                                            echo "</div>";

                                            echo "</div>"; // End of event container
                                        }

                                        $conn->close();
                                        ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include "includes/footer.php"; ?>

            <!-- jQuery and Bootstrap JS -->
            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

        </div>
    </div>
</div>
