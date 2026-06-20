<?php 
$page_title = "Gallery page HNS Admin";
include "includes/header.php";
?>
<style>
    .card {
        border: 1px solid #ddd;
        margin-bottom: 20px;
        text-align: center;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .carousel-inner img {
        width: 100%;
        height: auto;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
    }

    .btn {
        margin: 5px;
    }

    .form-control-file {
        border: 1px solid #ced4da;
        border-radius: 5px;
    }
    .mt-5 {
        padding-left: 30px; 
        padding-bottom: 30px;
    }
</style>
<div class="container mt-6">
<!-- First Container for the Form -->
<div class="container mt-5" >
    <h2> Gallery</h2>
    <form action="php/insert_gallery.php" method="POST" enctype="multipart/form-data" class="p-3">
        <div class="form-group">
            <label for="title">Event Title:</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>

        <div class="form-group">
            <label for="date">Event Date:</label>
            <input type="date" class="form-control" id="date" name="date" required>
        </div>

        <div class="form-group">
            <label for="caption">Caption:</label>
            <input type="text" class="form-control" id="caption" name="caption">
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
// Connect to the database
include "connect.php";

// Fetch event data
$sql_events = "SELECT * FROM gallery";
$result_events = $conn->query($sql_events);
?>

<!-- Second Container for Displaying Events -->
<div class="container">
    <div class="row">
        <?php while ($event = $result_events->fetch_assoc()) { ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                        <p class="card-text">
                            <time datetime="<?php echo $event['date']; ?>">
                                <?php echo date('l, F d, Y', strtotime($event['date'])); ?>
                            </time>
                        </p>
                        <p class="card-text"><?php echo htmlspecialchars($event['caption']); ?></p>

                        <!-- Fetch related images -->
                        <?php
                        $event_id = $event['id'];
                        $sql_images = "SELECT * FROM gallery_images WHERE gallery_id = $event_id";
                        $result_images = $conn->query($sql_images);
                        ?>

                        <div id="carousel<?php echo $event_id; ?>" class="carousel slide" data-ride="carousel">
                            <div class="carousel-inner">
                                <?php 
                                $active = "active";
                                while ($image = $result_images->fetch_assoc()) { ?>
                                    <div class="carousel-item <?php echo $active; ?>">
                                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>" class="d-block w-100" alt="Event Image">
                                    </div>
                                    <?php $active = ""; // Only the first image should be active ?>
                                <?php } ?>
                            </div>
                            <a class="carousel-control-prev" href="#carousel-<?php echo $event_id; ?>" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel-<?php echo $event_id; ?>" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>

                        <!-- Update and Delete buttons -->
                        <div class="mt-3">
                            <form action="php/update_gallery.php" method="post" style="display: inline;">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                            <form action="php/delete_gallery.php" method="post" style="display: inline;">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php
$conn->close();
?>
</div>


<?php 
include "includes/footer.php";
?>