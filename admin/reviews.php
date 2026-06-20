<?php
$page_title = "Reviews page HNS Admin";
include "includes/header.php";

// Connect to the database
include "connect.php";
// Default if not found
?>
<!-- HTML Form for Toggling Status -->
<div class="container mt-5">
    <?php
    // Delete review if delete button is pressed


    // Fetch reviews
    $sql = "SELECT id, name, email, rating, review FROM reviews ORDER BY created_at DESC";
    $result = $conn->query($sql);
    ?>

    <div class="container mt-5">
        <h2 class="text-center">User Reviews</h2>
        <br>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $id = $row['id'];
                        $name = htmlspecialchars($row['name']);
                        $email = htmlspecialchars($row['email']);
                        $rating = (int)$row['rating'];
                        $review = htmlspecialchars($row['review']);

                        // Generate star rating as ★ symbols
                        $stars = str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);
                ?>
                        <tr>
                            <td><?= $name ?></td>
                            <td><?= $email ?></td>
                            <td><?= $stars ?></td>
                            <td><?= $review ?></td>
                            <td>
                                <a href="php/delete_review.php?id=<?= $id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this review?');">Delete</a>
                            </td>

                        </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No reviews available.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php
    $conn->close();
    include "includes/footer.php";
    ?>