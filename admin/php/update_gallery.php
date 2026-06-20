<?php
include "header.php";

// Connect to the database
include "connect.php";

// Check if 'event_id' is set in the POST request and is a valid integer
if (isset($_POST['event_id']) && is_numeric($_POST['event_id'])) {
    $event_id = intval($_POST['event_id']); // Convert to integer for safety

    // Fetch event data
    $sql_event = "SELECT * FROM gallery WHERE id = $event_id";
    $result_event = $conn->query($sql_event);

    // Check if the event exists
    if ($result_event->num_rows > 0) {
        $event = $result_event->fetch_assoc();

        // Handle image replacement
        if (isset($_FILES['replace_image'])) {
            foreach ($_FILES['replace_image']['name'] as $image_id => $filename) {
                if (!empty($filename)) {
                    // Fetch the old image path
                    $sql_old_image = "SELECT image_path FROM gallery_images WHERE id = $image_id";
                    $result_old_image = $conn->query($sql_old_image);
                    if ($result_old_image->num_rows > 0) {
                        $old_image_data = $result_old_image->fetch_assoc();
                        $old_image_path = $old_image_data['image_path'];

                        // Upload new image
                        $tmp_name = $_FILES['replace_image']['tmp_name'][$image_id];
                        $new_image_name = basename($filename);
                        $upload_path = "../images/" . $new_image_name;

                        if (move_uploaded_file($tmp_name, $upload_path)) {
                            // Delete the old image file
                            if (file_exists($old_image_path)) {
                                unlink($old_image_path);
                            }
                            // Update the database with the new image path
                            $sql_update_image = "UPDATE gallery_images SET image_path = '$upload_path' WHERE id = $image_id";
                            $conn->query($sql_update_image);
                        }
                    }
                }
            }
        }

        // Update event if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $date = $conn->real_escape_string($_POST['date']);
            $caption = $conn->real_escape_string($_POST['caption']);

            $sql_update = "UPDATE gallery SET title='$title', date='$date', caption='$caption' WHERE id=$event_id";

            if ($conn->query($sql_update) === TRUE) {
                echo "<script>alert('Event updated successfully.'); window.location.href='../gallery.php';</script>";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        }

        // Handle image upload
        if (isset($_FILES['new_images'])) {
            $total_files = count($_FILES['new_images']['name']);
            for ($i = 0; $i < $total_files; $i++) {
                if ($_FILES['new_images']['error'][$i] == UPLOAD_ERR_OK) {
                    $tmp_name = $_FILES['new_images']['tmp_name'][$i];
                    $name = basename($_FILES['new_images']['name'][$i]);
                    $upload_path = "../images/" . $name;

                    if (move_uploaded_file($tmp_name, $upload_path)) {
                        $sql_insert = "INSERT INTO gallery_images (gallery_id, image_path) VALUES ($event_id, '$upload_path')";
                        $conn->query($sql_insert);
                    }
                }
            }
        }

        // Handle image deletion
        if (isset($_POST['delete_images'])) {
            foreach ($_POST['delete_images'] as $image_id) {
                // Fetch the old image path
                $sql_old_image = "SELECT image_path FROM gallery_images WHERE id = $image_id";
                $result_old_image = $conn->query($sql_old_image);
                if ($result_old_image->num_rows > 0) {
                    $old_image_data = $result_old_image->fetch_assoc();
                    $old_image_path = $old_image_data['image_path'];

                    // Delete the image file from the server
                    if (file_exists($old_image_path)) {
                        unlink($old_image_path);
                    }

                    // Delete the image record from the database
                    $sql_delete_image = "DELETE FROM gallery_images WHERE id = $image_id";
                    $conn->query($sql_delete_image);
                }
            }
        }
    } else {
        echo "Event not found.";
        exit;
    }
} else {
    echo "Invalid event ID.";
    exit;
}
?>

<!-- HTML Form for Updating the Event -->
<div class="container mt-5" style="padding-left: 30px; padding-bottom: 30px;">
    <h2>Update Gallery</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event['id']); ?>">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars($event['date']); ?>" required>
        </div>
        <div class="form-group">
            <label for="caption">Caption</label>
            <textarea class="form-control" id="caption" name="caption" rows="3" required><?php echo htmlspecialchars($event['caption']); ?></textarea>
        </div>

        <!-- Display existing images -->
        <h5>Existing Images</h5>
        <div class="existing-images">
            <?php
            $sql_images = "SELECT * FROM gallery_images WHERE gallery_id = $event_id";
            $result_images = $conn->query($sql_images);
            while ($image = $result_images->fetch_assoc()) {
                echo '<div class="image-wrapper">';
                echo '<img src="' . htmlspecialchars($image['image_path']) . '" class="img-thumbnail" style="width: 150px; height: auto;">';
                echo '<div class="form-group">';
                echo '<label for="replace_image_' . htmlspecialchars($image['id']) . '">Replace with new image:</label>';
                echo '<input type="file" class="form-control" id="replace_image_' . htmlspecialchars($image['id']) . '" name="replace_image[' . htmlspecialchars($image['id']) . ']">';
                echo '</div>';
                echo '<div class="form-group">';
                echo '<input type="checkbox" name="delete_images[]" value="' . htmlspecialchars($image['id']) . '"> Delete this image';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>

        <!-- Upload new images -->
        <div class="form-group">
            <label for="new_images">Upload New Images</label>
            <input type="file" class="form-control" id="new_images" name="new_images[]" multiple>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="../gallery.php" class="btn btn-secondary" >Cancel</a>
    </form>
</div>

<?php
$conn->close();


include "footer.php";
?>




