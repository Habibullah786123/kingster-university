<?php
$page_title = "HNS School Single Event Or Update Data";
include "includes/header.php";
?>
<style>
    /* Container and card adjustments */
    .container-fluid {
        padding-left: 30px;
        padding-right: 30px;
    }

    .card {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        border-radius: 15px;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    /* Title styling with animation */
    .fancy-title {
        font-size: 2rem;
        font-weight: bold;
        color: #007bff;
        text-transform: uppercase;
        position: relative;
        display: inline-block;
        animation: slideIn 1s ease-out;
    }

    /* Date styling */
    .event-date {
        font-size: 1.1rem;
        font-style: italic;
        color: #888;
        margin-bottom: 20px;
        animation: fadeIn 1.5s ease;
    }

    .event-date i {
        margin-right: 8px;
    }

    /* Card text adjustments */
    .card-text {
        font-size: 1rem;
        color: #555;
        line-height: 1.6;
    }

    /* Button styling */
    .btn {
        border-radius: 50px;
        padding: 10px 20px;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .btn-danger:hover {
        background-color: #d9534f;
    }

    /* Image hover effect */
    .event-image {
        border-radius: 10px;
        transition: transform 0.3s ease-in-out;
    }

    .event-image:hover {
        transform: scale(1.1);
    }

    /* Animation for sliding in cards */
    @keyframes slideIn {
        0% {
            transform: translateX(-20px);
            opacity: 0;
        }

        100% {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Animation for fading in */
    @keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    /* Animate the entire card on scroll */
    .animated-card {
        opacity: 0;
        transform: translateY(50px);
        transition: all 0.6s ease-out;
    }

    /* Scroll animation trigger */
    .animated-card.in-view {
        opacity: 1;
        transform: translateY(0);
    }

    /* Make the layout more spacious */
    .row {
        margin-left: 0;
        margin-right: 0;
    }

    .col-md-6 {
        padding-left: 15px;
        padding-right: 15px;
    }

    .mb-4 {
        max-width: 100%;
        flex: 100%;
    }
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

</style>
<?php
// Database connection
include "connect.php";

// Check if an event ID is provided in the URL
if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']); // Sanitize the ID to prevent SQL injection

    // Fetch the event details using the provided ID
    $sql_event = "SELECT * FROM events WHERE id = $event_id";
    $result_event = $conn->query($sql_event);

    // Check if the event exists
    if ($result_event->num_rows > 0) {
        $event = $result_event->fetch_assoc();

        // Fetch the first associated image to display at the top
        $sql_image_top = "SELECT * FROM event_images WHERE event_id = $event_id LIMIT 1";
        $result_image_top = $conn->query($sql_image_top);
        $top_image = $result_image_top->fetch_assoc();

        // Display the top image (if exists) as a banner
        if ($top_image) {
            $top_image_path = htmlspecialchars($top_image['image_path']);
            echo "<div class='kingster-page-title-wrap kingster-style-medium kingster-left-align' style='background-image: url(\"admin/images/$top_image_path\"); height: 400px'>";
            echo "<div class='kingster-page-title-container kingster-container'>";
            echo "<div class='kingster-page-title-content kingster-item-pdlr'>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
        }

        // Event description and other details below the top image
        echo "<div class='row mt-4 mb-4'>"; // Bootstrap row
        echo "<div class='col-md-8 offset-md-2'>"; // Center the content

        // Event details
        echo "<div class='card'>";
        echo "<div class='card-body'>";
        echo "<h4 class='card-title fancy-title'>" . htmlspecialchars($event['event_name']) . "</h4>";
        echo "<p class='event-date'><i class='fas fa-calendar-alt'></i> " . date('l, F d, Y', strtotime($event['event_date'])) . "</p>";
        echo "<p class='event-time'><i class='fas fa-clock'></i> " . date('g:i A', strtotime($event['event_time'])) . "</p>";
        // Optionally include the event description or remove it if not needed
        echo "<p class='card-text'>" . nl2br(htmlspecialchars($event['event_description'])) . "</p>";
        echo "</div>";

        // Fetch and display all associated images (excluding the top image)
        $sql_images = "SELECT * FROM event_images WHERE event_id = $event_id AND id != {$top_image['id']}";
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
<?php
        echo "</div>"; // End card
        echo "</div>"; // End column
        echo "</div>"; // End row
    } else {
        echo "<p class='text-center'>Event not found.</p>";
    }
} else {
    echo "<p class='text-center'>No event selected.</p>";
}

$conn->close();
?>


<?php include "includes/footer.php"; ?>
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