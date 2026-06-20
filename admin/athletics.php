<?php
$page_title = "Athelatics page HNS Admin";
include "includes/header.php";
?>
<style>
    .container-mts {
        border: 1px solid #ddd;
        /* Light border */
        border-radius: 10px;
        /* Rounded corners */
        padding: 20px;
        /* Space inside the container */
        margin-bottom: 30px;
        /* Space between each container */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        /* Subtle shadow for separation */
        background-color: #fff;
        /* White background for clarity */
    }

    h2 {
        font-size: 24px;
        margin-bottom: 15px;
    }

    .img-fluid {
        height: 450px;
        /* Set the desired height */
        object-fit: cover;
        /* Ensures the image fills the area without distortion */
        width: 100%;
        /* Ensures the image remains responsive */
        border-radius: 10px;
        /* Optional: Rounded corners */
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
        /* Space between buttons */
    }
</style>
<div class="container mt-6" style="padding-left: 30px; padding-bottom: 30px;">
    <div class="container mt-5">
        <h2> Athletics</h2>
        <form action="php/insert_athletics.php" method="POST" enctype="multipart/form-data" class="p-3">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>

            <div class="form-group">
                <label for="discription">Discription:</label>
                <textarea class="form-control" id="discription" name="discription"></textarea>
            </div>

            <div class="form-group">
                <label for="images">Upload Images:</label>
                <input type="file" class="form-control-file" id="images" name="images[]" multiple accept="image/*" required>
                <small class="form-text text-muted">You can upload multiple images.</small>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <?php
    // view_gallery.php

    // Database connection
    include "connect.php";

    // Fetch athletics data
    $sql_events = "SELECT * FROM athletics";
    $result_events = $conn->query($sql_events);

    while ($event = $result_events->fetch_assoc()) {
        echo "<div class='container-mts mt-5'>";
        echo "<h2>" . $event['title'] . "</h2>";
        echo "<p><strong>Date:</strong> " . date('l, F d, Y', strtotime($event['date'])) . "</p>";
        echo "<p>" . nl2br(htmlspecialchars($event['description'])) . "</p>"; // Print description with line breaks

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
                echo "<img src='images/" . htmlspecialchars($image['image_path']) . "' class='img-fluid' alt='Athletics Image'>";
                echo "</div>";
                $active = false;
            }
            echo "</div>";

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
?>
<div class="mt-3">
    <form action="php/update_athletics.php" method="post" style="display: inline;">
        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
    </form>
    <form action="php/delete_athletics.php" method="post" style="display: inline;">
        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
</div>
</div>
<?php
        // Add Update and Delete buttons
        // End of event container
    }
    

    $conn->close();
    ?>

</div>

<?php
include "includes/footer.php";
?>