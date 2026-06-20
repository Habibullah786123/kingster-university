<?php
// Database connection
include "connect.php";

// Initialize variables
$id = isset($_GET['id']) ? $_GET['id'] : null;
$message = '';

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $user_name = $_POST['user_name'];
    $user_role = $_POST['user_role'];
    $user_email = $_POST['user_email'];
    $user_cnic = $_POST['user_cnic'];
    $user_phone = $_POST['user_phone'];
    $user_password = $_POST['user_password'];

    // Handle image upload
    $user_image = $_FILES['user_image'];
    $target_dir = "../images/";
    $target_file = $target_dir . basename($user_image["name"]);
    $image_uploaded = false;

    if ($user_image['size'] > 0 && move_uploaded_file($user_image["tmp_name"], $target_file)) {
        $image_uploaded = true;
    } elseif ($user_image['size'] > 0) {
        $message = "Error uploading image.";
    }

    // Prepare update statement
    if (!empty($user_password)) {
        // Hash the new password
        $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

        // Prepare statement depending on whether an image was uploaded
        if ($image_uploaded) {
            $stmt = $conn->prepare("UPDATE users SET user_name = ?, user_role = ?, user_email = ?, user_cnic = ?, user_phone = ?, user_image = ?, user_password = ? WHERE id = ?");
            $stmt->bind_param("sssssssi", $user_name, $user_role, $user_email, $user_cnic, $user_phone, $target_file, $hashed_password, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET user_name = ?, user_role = ?, user_email = ?, user_cnic = ?, user_phone = ?, user_password = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $user_name, $user_role, $user_email, $user_cnic, $user_phone, $hashed_password, $id);
        }
    } else {
        // If no new password, just update other fields
        if ($image_uploaded) {
            $stmt = $conn->prepare("UPDATE users SET user_name = ?, user_role = ?, user_email = ?, user_cnic = ?, user_phone = ?, user_image = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $user_name, $user_role, $user_email, $user_cnic, $user_phone, $target_file, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET user_name = ?, user_role = ?, user_email = ?, user_cnic = ?, user_phone = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $user_name, $user_role, $user_email, $user_cnic, $user_phone, $id);
        }
    }

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully'); window.location.href='../users.php';</script>";
    } else {
        $message = "Error updating user: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Fetch user details if ID is set
if (!empty($id)) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        echo "<script>alert('User not found'); window.location.href='../users.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No user ID specified'); window.location.href='../users.php';</script>";
    exit;
}
include "header.php";
?>

    <div class="container mt-5">
        <h2>Edit User</h2>
        <?php if ($message) : ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
            <div class="form-group">
                <label for="user_name">User Name</label>
                <input type="text" class="form-control" id="user_name" name="user_name" value="<?php echo htmlspecialchars($user['user_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_role">User Role</label>
                <input type="text" class="form-control" id="user_role" name="user_role" value="<?php echo htmlspecialchars($user['user_role']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_email">User Email</label>
                <input type="email" class="form-control" id="user_email" name="user_email" value="<?php echo htmlspecialchars($user['user_email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_cnic">User CNIC</label>
                <input type="text" class="form-control" id="user_cnic" name="user_cnic" value="<?php echo htmlspecialchars($user['user_cnic']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_phone">User Phone</label>
                <input type="text" class="form-control" id="user_phone" name="user_phone" value="<?php echo htmlspecialchars($user['user_phone']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_image">User Image</label>
                <input type="file" class="form-control-file" id="user_image" name="user_image">
                <small class="form-text text-muted">Current Image: <img src="<?php echo htmlspecialchars($user['user_image']); ?>" alt="User Image" style="width: 50px; height: auto;"></small>
            </div>
            <div class="form-group">
                <label for="user_password">Password</label>
                <input type="password" class="form-control" id="user_password" name="user_password" placeholder="Leave blank to keep current password">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update User</button>
                <a href="../users.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

<?php
// Close the connection
$conn->close();
include "footer.php";
?>