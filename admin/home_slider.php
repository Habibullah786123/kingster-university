<?php 
$page_title = "Home-slider page HNS Admin";
include "includes/header.php";

// Connect to the database
include "connect.php";
?>

<div class="container mt-6">
    <div class="container mt-5">
        <h2>Upload Image</h2>
        <form action="php/insert_slider.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="image" class="form-label">Select Image</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>

    <?php
    // Fetch images from the database
    $sql = "SELECT * FROM home_slider";
    $result = $conn->query($sql);
    ?>
    
    <div class="container mt-5">
        <h2>Update Images</h2>

        <?php if ($result->num_rows > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Current Image</th>
                            <th>Update Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><img src="images/<?php echo htmlspecialchars($row['image_path']); ?>" alt="Image" style="height: 100px;"></td>
            <td>
                <form action="php/update_slider.php" method="post" enctype="multipart/form-data">
                    <input type="file" class="form-control" id="image_<?php echo $row['id']; ?>" name="image" accept="image/*">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            </td>
            <td>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <button type="submit" name="delete" class="btn btn-danger" formnovalidate>Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>

                </table>
        <?php else: ?>
            <p>No images found.</p>
        <?php endif; ?>
    </div>
</div>

<?php

$conn->close(); // Close the connection
include "includes/footer.php";
?>
