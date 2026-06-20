<?php 
$page_title = "Admin-Users page HNS Admin";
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
    img{
        max-width: 100px;
    }
</style>
<div class="container mt-6">
<!-- First Container for the Form -->
<div class="container mt-5" >
    <h2> Add Users</h2>
    <form action="php/insert_Users.php" method="POST" enctype="multipart/form-data" class="p-3">
        <div class="form-group">
            <label for="user_name">User Name:</label>
            <input type="text" class="form-control" id="user_name" name="user_name" required>
        </div>
        <div class="form-group">
            <label for="user_role">User role:</label>
            <input type="text" class="form-control" id="user_role" name="user_role" required>
        </div>
        <div class="form-group">
            <label for="user_email">User Email:</label>
            <input type="email" class="form-control" id="user_email" name="user_email" required>
        </div>
        <div class="form-group">
            <label for="user_cnic">User CNIC:</label>
            <input type="number" class="form-control" id="user_cnic" name="user_cnic" required>
        </div>
        <div class="form-group">
            <label for="user_phone">User Phone:</label>
            <input type="number" class="form-control" id="user_phone" name="user_phone" required>
        </div>
        <div class="form-group">
            <label for="user_password">User Password:</label>
            <input type="password" class="form-control" id="user_password" name="user_password" required>
        </div>


        <div class="form-group">
            <label for="images">Profile Images:</label>
            <input type="file" class="form-control-file" id="user_image" name="user_image" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<?php
// Database connection
include "connect.php";
// Fetch user data
$query = "SELECT * FROM users";
$result = $conn->query($query);
?>

    <div class="container mt-5">
        <h2>User List</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Image</th>
                    <th>User Name</th>
                    <th>User Role</th>
                    <th>User Email</th>
                    <th>User CNIC</th>
                    <th>User Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td><img src='images/" . htmlspecialchars($row["user_image"]) . "' alt='Profile Image' style=' height: auto;'></td>";
                        echo "<td>" . htmlspecialchars($row["user_name"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["user_role"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["user_email"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["user_cnic"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["user_phone"]) . "</td>";
                        echo "<td>";
                        echo "<a href='php/update_user.php?id=" . $row["id"] . "' class='btn btn-info btn-sm'>Edit</a> ";
                        echo "<a href='php/delete_user.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center'>No records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Close the connection
$conn->close();
?>
</div>


<?php 
include "includes/footer.php";
?>