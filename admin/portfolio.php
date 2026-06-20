<?php
$page_title = "Portfolio page HNS Admin";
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
        <h2 class="mb-4">Create Portfolio</h2>
        <form action="php/insert_portfolio.php" method="POST" enctype="multipart/form-data">
            <!-- Event Name -->
            <div class="mb-3">
                <label for="portfolioName" class="form-label">Portfolio Name</label>
                <input type="text" class="form-control" id="portfolioName" name="portfolio_name" required>
            </div>

            <!-- portfolio Date -->
            <div class="mb-3">
                <label for="portfoliotitle" class="form-label">Portfolio Title</label>
                <input type="text" class="form-control" id="portfoliotitle" name="portfolio_title" required>
            </div>

            <!-- portfolio Time -->
            

            <!-- portfolio Description -->
            <div class="mb-3">
                <label for="portfolioDescription" class="form-label">Portfolio Description</label>
                <textarea class="form-control" id="portfolioDescription" name="portfolio_description" rows="4" required></textarea>
            </div>

            <!-- portfolio Images -->
            <div class="mb-3">
                <label for="portfolioImages" class="form-label">Upload portfolio Images</label>
                <input type="file" class="form-control" id="portfolioImages" name="portfolio_images[]" multiple required>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Submit Event</button>
        </form>
    </div>
    <?php
    // Connect to the database
    include "connect.php";

    // Fetch event data
    $sql_portfolio = "SELECT * FROM portfolio";
    $result_portfolio = $conn->query($sql_portfolio);
    ?>

    <!-- Second Container for Displaying portfolios -->
    <div class="container">
        <div class="row">
            <?php while ($portfolio = $result_portfolio->fetch_assoc()) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"><?php echo htmlspecialchars($portfolio['portfolio_name']); ?></h4>
                            <h6 class="card-title"><span>Title:</span><?php echo htmlspecialchars($portfolio['portfolio_title']); ?></h6>
                            
                            


                            <p class="card-text"><?php echo nl2br(htmlspecialchars($portfolio['portfolio_description'])); ?></p>

                            <!-- Fetch related images -->
                            <?php
                            $portfolio_id = $portfolio['id'];
                            $sql_images = "SELECT * FROM portfolio_images WHERE portfolio_id = $portfolio_id";
                            $result_images = $conn->query($sql_images);
                            ?>

                            <div id="carousel<?php echo $portfolio_id; ?>" class="carousel slide" data-ride="carousel">
                                <div class="carousel-inner">
                                    <?php
                                    $active = "active";
                                    while ($image = $result_images->fetch_assoc()) { ?>
                                        <div class="carousel-item <?php echo $active; ?>">
                                            <img src="images/<?php echo htmlspecialchars($image['image_path']); ?>" class="d-block w-100" alt="portfolio Image">
                                        </div>
                                        <?php $active = ""; // Only the first image should be active 
                                        ?>
                                    <?php } ?>
                                </div>
                                <a class="carousel-control-prev" href="#carousel<?php echo $portfolio_id; ?>" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel<?php echo $portfolio_id; ?>" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>

                            <!-- Update and Delete buttons -->
                            <div class="mt-3">
                                <form action="php/update_portfolio.php" method="post" style="display: inline;">
                                    <input type="hidden" name="portfolio_id" value="<?php echo $portfolio['id']; ?>">
                                    
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                                <form action="php/delete_portfolio.php" method="post" style="display: inline;">
                                    <input type="hidden" name="portfolio_id" value="<?php echo $portfolio['id']; ?>">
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