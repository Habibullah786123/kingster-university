<?php
$page_title = "Single-Admission page HNS Admin";
include 'connect.php'; // Your database connection

// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Clean the input

    // Fetch data for the specific admission form
    $sql = "SELECT * FROM admission_form WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    // Check if a record exists
    if (mysqli_num_rows($result) == 1) {
        $form_data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('No record found for the given ID.'); window.location.href='index.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='index.php';</script>";
    exit;
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Admission Form</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- Include Bootstrap CSS and JS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

		<link rel="stylesheet" href="css/style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-custom {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .card-header-custom {
            background-color: #007bff;
            color: #fff;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .section-header {
            font-size: 1.5rem;
            color: #007bff;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
        .info-item {
            margin-bottom: 15px;
        }
        .info-item strong {
            font-weight: 600;
            color: #343a40;
        }
        .info-item span {
            color: #6c757d;
        }
        .guardian-message {
            font-style: italic;
            color: #555;
        }
        /* Floating button styles */
        .back-button {
            position: fixed;
            bottom: 20px; /* Adjust as needed */
            right: 20px; /* Adjust as needed */
            z-index: 1000; /* Ensures it's on top of other elements */
            background-color: #007bff; /* Button color */
            color: white; /* Text color */
            border: none; /* Remove border */
            border-radius: 50px; /* Rounded edges */
            padding: 10px 20px; /* Padding for the button */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Shadow for 3D effect */
            transition: background-color 0.3s; /* Smooth background change */
        }
        .back-button:hover {
            background-color: #0056b3; /* Darker shade on hover */
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-5">Admission Form Details</h2>
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Card for Student Information -->
            <div class="card card-custom">
                <div class="card-header card-header-custom text-white">
                    <h4 class="mb-0">Student Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="../upload/<?php echo htmlspecialchars($form_data['profile_image']); ?>" alt="Profile Image" class="profile-img mb-4">
                        </div>
                        <div class="col-md-8">
                            <div class="info-item">
                                <strong>Name:</strong> <span><?php echo htmlspecialchars($form_data['name']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Class:</strong> <span><?php echo htmlspecialchars($form_data['for_class']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Nationality:</strong> <span><?php echo htmlspecialchars($form_data['nationality']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Religion:</strong> <span><?php echo htmlspecialchars($form_data['religion']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Gender:</strong> <span><?php echo htmlspecialchars($form_data['gender']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Date of Birth:</strong> <span><?php echo htmlspecialchars($form_data['dob']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Place of Birth:</strong> <span><?php echo htmlspecialchars($form_data['place_of_birth']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Address:</strong> <span><?php echo htmlspecialchars($form_data['address']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Languages:</strong> <span><?php echo htmlspecialchars($form_data['languages']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card for Parent Information -->
            <div class="card card-custom">
                <div class="card-header card-header-custom text-white">
                    <h4 class="mb-0">Parent Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="section-header">Father's Information</div>
                            <div class="info-item">
                                <strong>Father's Name:</strong> <span><?php echo htmlspecialchars($form_data['father_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's CNIC:</strong> <span><?php echo htmlspecialchars($form_data['father_cnic']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's Mobile:</strong> <span><?php echo htmlspecialchars($form_data['father_mobile']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's Occupation:</strong> <span><?php echo htmlspecialchars($form_data['father_occupation']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's Qualification:</strong> <span><?php echo htmlspecialchars($form_data['father_qualification']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's Office Address:</strong> <span><?php echo htmlspecialchars($form_data['father_office_address']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's Office Contact:</strong> <span><?php echo htmlspecialchars($form_data['father_office_contact']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Father's Email:</strong> <span><?php echo htmlspecialchars($form_data['father_email']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="section-header">Mother's Information</div>
                            <div class="info-item">
                                <strong>Mother's Name:</strong> <span><?php echo htmlspecialchars($form_data['mother_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's CNIC:</strong> <span><?php echo htmlspecialchars($form_data['mother_cnic']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's Mobile:</strong> <span><?php echo htmlspecialchars($form_data['mother_mobile']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's Occupation:</strong> <span><?php echo htmlspecialchars($form_data['mother_occupation']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's Qualification:</strong> <span><?php echo htmlspecialchars($form_data['mother_qualification']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's Office Address:</strong> <span><?php echo htmlspecialchars($form_data['mother_office_address']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's Office Contact:</strong> <span><?php echo htmlspecialchars($form_data['mother_office_contact']); ?></span>
                            </div>
                            <div class="info-item">
                                <strong>Mother's Email:</strong> <span><?php echo htmlspecialchars($form_data['mother_email']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card for Guardian Information -->
            <div class="card card-custom">
                <div class="card-header card-header-custom text-white">
                    <h4 class="mb-0">Guardian Information</h4>
                </div>
                <div class="card-body">
                    <?php if ($form_data['guardian_relation'] === 'Father' || $form_data['guardian_relation'] === 'Mother'): ?>
                        <p class="guardian-message">The guardian is the <?php echo htmlspecialchars($form_data['guardian_relation']); ?></p>
                    <?php else: ?>
                    
                    <div class="info-item">
                        <strong>Guardian's Name:</strong> <span><?php echo htmlspecialchars($form_data['guardian_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Relation:</strong> <span><?php echo htmlspecialchars($form_data['guardian_relation']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Guardian's Mobile:</strong> <span><?php echo htmlspecialchars($form_data['guardian_mobile']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Guardian's Email:</strong> <span><?php echo htmlspecialchars($form_data['guardian_email']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Card for Previous School Information -->
            <div class="card card-custom">
                <div class="card-header card-header-custom text-white">
                    <h4 class="mb-0">Previous School Information</h4>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <strong>Last School:</strong> <span><?php echo htmlspecialchars($form_data['last_school']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Last Class:</strong> <span><?php echo htmlspecialchars($form_data['last_class']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Reason for Leaving:</strong> <span><?php echo htmlspecialchars($form_data['reason_leaving']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Card for Health Information -->
            <div class="card card-custom">
                <div class="card-header card-header-custom text-white">
                    <h4 class="mb-0">Health Information</h4>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <strong>Vision:</strong> <span><?php echo htmlspecialchars($form_data['vision']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Speaking:</strong> <span><?php echo htmlspecialchars($form_data['speaking']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Hearing:</strong> <span><?php echo htmlspecialchars($form_data['hearing']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Listening:</strong> <span><?php echo htmlspecialchars($form_data['listening']); ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Floating Back Button -->
<a href="index.php" class="back-button">Back</a>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
