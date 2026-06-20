<?php 
$page_title = "Home page HNS Admin";
include "includes/header.php";

// Connect to the database
include "connect.php";
 // Default if not found
?>

<!-- HTML Form for Toggling Status -->
<div class="container mt-5">
    

    <h2 class="text-center">Admission Forms</h2>
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Father's CNIC</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subm At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Fetch admission form data
            $sql = "SELECT af.id, af.profile_image, af.name, af.father_name, af.father_cnic, af.submitted_at, af.father_email, af.father_mobile 
                    FROM admission_form af  ORDER BY submitted_at DESC";
            $result = $conn->query($sql);

            // Check for results and fetch data
            if ($result->num_rows > 0) {
                while ($form = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($form['profile_image']): ?>
                                <img src="../upload/<?php echo $form['profile_image']; ?>" alt="Profile Image" class="img-thumbnail" style="width: 100px; height: 100px;">
                            <?php else: ?>
                                <img src="uploads/default.png" alt="Default Image" class="img-thumbnail" style="width: 100px; height: 100px;">
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($form['name']); ?></td>
                        <td><?php echo htmlspecialchars($form['father_name']); ?></td>
                        <td><?php echo htmlspecialchars($form['father_cnic']); ?></td>
                        <td><?php echo htmlspecialchars($form['father_email']); ?></td>
                        <td><?php echo htmlspecialchars($form['father_mobile']); ?></td>
                        <td><?php echo htmlspecialchars($form['submitted_at']); ?></td>
                        <td>
                            <a href="view_form.php?id=<?php echo $form['id']; ?>" class="btn btn-primary btn-sm">View</a>
                        </td>
                    </tr>
                <?php endwhile; 
            } else {
                echo "<tr><td colspan='7' class='text-center'>No admission forms found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php 
$conn->close(); // Close the connection
include "includes/footer.php";
?> 
