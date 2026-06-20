<?php
$page_title = "HNS School Events & Updates";
include "includes/header.php";
?>

<div class="kingster-page-title-wrap kingster-style-medium kingster-left-align" style="background-image: url('images/events.JPG'); background-size: cover; background-position: center;">
    <div class="kingster-header-transparent-substitute"></div>
    <div class="kingster-page-title-overlay"></div>
    <div class="kingster-page-title-container kingster-container">
        <div class="kingster-page-title-content kingster-item-pdlr">
            <h1 class="kingster-page-title">Event & Updates</h1>
        </div>
    </div>
</div>

</div>
<div class="kingster-page-wrapper" id="kingster-page-wrapper">
    <div class="gdlr-core-page-builder-body">
        <div class="gdlr-core-pbf-wrapper ">
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-event-item gdlr-core-item-pdb">
                            <div class="gdlr-core-event-item-holder clearfix" style="display: flex;">
                                <?php
                                // Database connection
                                include "connect.php";

                                // Fetch event data with only one image per event
                                $sql = "SELECT e.id, e.event_name, e.event_date, e.event_time, MIN(ei.image_path) AS image_path
        FROM events e 
        LEFT JOIN event_images ei ON e.id = ei.event_id 
        GROUP BY e.id 
        ORDER BY e.event_date DESC"; // Modify the ORDER BY clause as needed

                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        // Format the date for display
                                        $date = new DateTime($row['event_date']);
                                        $day = $date->format('d');
                                        $month = $date->format('M');

                                        // Format the time to AM/PM
                                        $time = date('h:i A', strtotime($row['event_time'])); // Assuming event_time is in HH:mm format

                                        // Image path (fallback in case of no images)
                                        $image_path = !empty($row['image_path']) ? $row['image_path'] : 'images/default-image.jpg';

                                        // Output event item in the desired format
                                        echo '<div class="gdlr-core-event-item-list gdlr-core-style-grid gdlr-core-item-pdlr gdlr-core-column-20 gdlr-core-column-first clearfix" style="margin-bottom: 45px;">
                <div class="gdlr-core-event-item-thumbnail">
                    <a href="single_event.php?id=' . $row['id'] . '"><img src="admin/images/' . htmlspecialchars($image_path) . '" width="700" height="450" alt="" /></a>
                </div>
                <span class="gdlr-core-event-item-info gdlr-core-type-start-date-month">
                    <span class="gdlr-core-date">' . htmlspecialchars($day) . '</span>
                    <span class="gdlr-core-month">' . htmlspecialchars($month) . '</span>
                </span>
                <div class="gdlr-core-event-item-content-wrap">
                    <h3 class="gdlr-core-event-item-title"><a href="single_event.php?id=' . $row['id'] . '">' . htmlspecialchars($row['event_name']) . '</a></h3>
                    <div class="gdlr-core-event-item-info-wrap">
                        <span class="gdlr-core-event-item-info gdlr-core-type-time">
                            <span class="gdlr-core-head"><i class="icon_clock_alt"></i></span>
                            <span class="gdlr-core-tail">' . htmlspecialchars($time) . '</span>
                        </span>
                    </div>
                </div>
            </div>';
                                    }
                                } else {
                                    echo "<p>No events found.</p>";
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
</div>
<?php
include "includes/footer.php";
?>