<?php 
$page_title = "contact page HNS Admin";
include "includes/header.php";

// Connect to the database
include "connect.php"; // Ensure this file contains your mysqli connection
 // Default if not found
?>

<!-- HTML Form for Toggling Status -->
<div class="container mt-5">
    

    <h2 class="text-center">Contact Form Submissions</h2>
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Fetch contact form submissions
            $sql = "SELECT * FROM contact_submissions ORDER BY created_at DESC"; // Fetch all submissions, ordered by creation date
            $result = $conn->query($sql);

            // Check for results and fetch data
            if ($result->num_rows > 0) {
                while ($submission = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($submission['id']); ?></td>
                        <td><?php echo htmlspecialchars($submission['name']); ?></td>
                        <td><?php echo htmlspecialchars($submission['email']); ?></td>
                        <td><?php echo htmlspecialchars($submission['message']); ?></td>
                        <td><?php echo htmlspecialchars($submission['created_at']); ?></td>
                    </tr>
                <?php endwhile; 
            } else {
                echo "<tr><td colspan='5' class='text-center'>No contact submissions found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php 
$conn->close(); // Close the connection
include "includes/footer.php";
?>
