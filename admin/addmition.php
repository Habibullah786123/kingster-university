<?php
$page_title = "Admission page of HNS Admin";
include "includes/header.php";

// Database connection
include "connect.php";
// Check if the form is submitted for update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Update the dates in the database
    $sql = "UPDATE admission_status SET start_date = ?, end_date = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $start_date, $end_date, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Dates updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating record: " . $conn->error . "');</script>";
    }

    $stmt->close(); // Close statement
}

// Fetch the current admission status from the database
$sql = "SELECT * FROM admission_status LIMIT 1"; // Adjust as needed
$result = $conn->query($sql);
$status_info = $result->fetch_assoc();

// Check if data is fetched
if ($status_info) {
    $id = $status_info['id'];
    $start_date = $status_info['start_date'];
    $end_date = $status_info['end_date'];
    $status = $status_info['status'];
} else {
    echo "No status found.";
}

 // Close the connection

$sql = "SELECT * FROM admission_status LIMIT 1"; // Adjust this to fetch the status of the admission form you want
$result = $conn->query($sql);
$status_info = $result->fetch_assoc();
$id = $status_info['id'];
$current_status = $status_info['status']; // Default if not found
?>

<!-- HTML Form for Toggling Status -->
<div class="container mt-5">
    <form method="POST" action="php/update_addmition_status.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="hidden" name="current_status" value="<?php echo $current_status; ?>">
        <div class="d-flex justify-content-end mb-3">
            <button type="submit" class="btn btn-sm <?php echo ($current_status == 'active') ? 'btn-danger' : 'btn-success'; ?>">
                <?php echo ($current_status == 'active') ? 'Deactivate' : 'Activate'; ?>
            </button>
        </div>
    </form>

    <h2>Admission Status</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $start_date; ?></td>
                <td><?php echo $end_date; ?></td>
                <td><?php echo $status; ?></td>
                <td>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#updateModal">Update</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Update Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Update Admission Dates</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="datetime-local" class="form-control" name="start_date" value="<?php echo date('Y-m-d\TH:i', strtotime($start_date)); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="datetime-local" class="form-control" name="end_date" value="<?php echo date('Y-m-d\TH:i', strtotime($end_date)); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>


<?php 
include "includes/footer.php";
?>