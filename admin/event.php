<?php
$page_title = "event page HNS Admin";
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
    <div class="container mt-5">
        <h2 class="mb-4">Create Event</h2>
        <form action="php/insert_event.php" method="POST" enctype="multipart/form-data">
            <!-- Event Name -->
            <div class="mb-3">
                <label for="eventName" class="form-label">Event Name</label>
                <input type="text" class="form-control" id="eventName" name="event_name" required>
            </div>

            <!-- Event Date -->
            <div class="mb-3">
                <label for="eventDate" class="form-label">Event Date</label>
                <input type="date" class="form-control" id="eventDate" name="event_date" required>
            </div>

            <!-- Event Time -->
            <div class="mb-3">
                <label for="eventTime" class="form-label">Event Time</label>
                <input type="time" class="form-control" id="eventTime" name="event_time" required>
            </div>

            <!-- Event Description -->
            <div class="mb-3">
                <label for="eventDescription" class="form-label">Event Description</label>
                <textarea class="form-control" id="eventDescription" name="event_description" rows="4" required></textarea>
            </div>

            <!-- Event Images -->
            <div class="mb-3">
                <label for="eventImages" class="form-label">Upload Event Images</label>
                <input type="file" class="form-control" id="eventImages" name="event_images[]" multiple required>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Submit Event</button>
        </form>
    </div>
    <?php
    // Connect to the database
    include "connect.php";

    // Fetch event data
    $sql_events = "SELECT * FROM events";
    $result_events = $conn->query($sql_events);
    ?>

    <!-- Second Container for Displaying Events -->
    <div class="container">
        <div class="row">
            <?php while ($event = $result_events->fetch_assoc()) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                            <p class="card-text">
                                <time datetime="<?php echo $event['event_date']; ?>">
                                    <?php echo date('l, F d, Y', strtotime($event['event_date'])); ?>
                                </time>
                            </p>
                            <p class="card-text">
                                Time: <?php echo date('h:i A', strtotime($event['event_time'])); ?>
                            </p>


                            <p class="card-text"><?php echo nl2br(htmlspecialchars($event['event_description'])); ?></p>

                            <!-- Fetch related images -->
                            <?php
                            $event_id = $event['id'];
                            $sql_images = "SELECT * FROM event_images WHERE event_id = $event_id";
                            $result_images = $conn->query($sql_images);
                            ?>

                            <div id="carousel<?php echo $event_id; ?>" class="carousel slide" data-ride="carousel">
                                <div class="carousel-inner">
                                    <?php
                                    $active = "active";
                                    while ($image = $result_images->fetch_assoc()) { ?>
                                        <div class="carousel-item <?php echo $active; ?>">
                                            <img src="images/<?php echo htmlspecialchars($image['image_path']); ?>" class="d-block w-100" alt="Event Image">
                                        </div>
                                        <?php $active = ""; // Only the first image should be active 
                                        ?>
                                    <?php } ?>
                                </div>
                                <a class="carousel-control-prev" href="#carousel<?php echo $event_id; ?>" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel<?php echo $event_id; ?>" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>

                            <!-- Update and Delete buttons -->
                            <div class="mt-3">
                                <form action="php/update_event.php" method="post" style="display: inline;">
                                    <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                                <form action="php/delete_event.php" method="post" style="display: inline;">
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
</div>
<?php
$conn->close();

include "includes/footer.php";
?>