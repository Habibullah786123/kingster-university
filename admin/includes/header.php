<?php
// Start the session
session_start();
include 'connect.php';

// Check if the user is logged in by checking if 'user_id' exists in the session
if (!isset($_SESSION['user_id'])) {
    // If the session does not exist, redirect to login page
    header("Location: login.html");
    exit();
}

// Now fetch the user data based on the session user_id
$user_id = $_SESSION['user_id'];

// Prepare and execute the query to fetch user details
$stmt = $conn->prepare("SELECT user_name,  user_image FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id); // 'i' for integer binding
$stmt->execute();
$stmt->bind_result($user_name, $img_path);
$stmt->fetch();
$stmt->close();

// Query to get the user role
$role_query = "SELECT user_role FROM users WHERE id = $user_id";
$roles = mysqli_query($conn, $role_query);

// Fetch the role from the result
$admin_role = mysqli_fetch_assoc($roles);
$admins_role = $admin_role['user_role'];

// Close the connection
$conn->close();
?>
<!doctype html>
<html lang="en">

<head>
<title><?php if (isset($page_title)) {
				echo "$page_title";
			} ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="icon" type="image/png" href="images/hns logo-02.png"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<style>
    .mt-5 {
        padding-left: 30px; 
        padding-bottom: 30px;
    }
    /* Style adjustments */
    h1 .logo img {
        max-width: 200px;
        height: 45px;
        background: white;
        border-radius: 10px;
    }

    .user-info {
        text-align: center;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .user-info:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .user-box {
        display: flex;
        align-items: center;
    }

    .user-img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 2px solid #007bff;
    }

    .user-details {
        text-align: left;
    }

    .user-name {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        color: #343a40;
    }

    .btn-logout {
        display: inline-block;
        padding: 6px 12px;
        font-size: 14px;
        color: #fff;
        background-color: #007bff;
        border-radius: 5px;
        text-decoration: none;
        margin-top: 5px;
        transition: background-color 0.3s ease;
    }

    .btn-logout:hover {
        background-color: #0056b3;
    }
</style>

<body>

    <div class="wrapper d-flex align-items-stretch">
        <nav id="sidebar">
            <div class="custom-menu">
                <button type="button" id="sidebarCollapse" class="btn btn-primary">
                    <i class="fa fa-bars"></i>
                    <span class="sr-only">Toggle Menu</span>
                </button>
            </div>
            <div class="p-4">
                <h1>
                    <a href="index.php" class="logo">
                        <img src="../images/hns logo-03.png" alt="Portfolio Agency Logo">
                    </a>
                </h1>
                <ul class="list-unstyled components mb-5">
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'index.php') !== false ? 'active' : ''; ?>">
                        <a href="index.php"><span class="fa fa-home mr-3"></span> Home</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'addmition.php') !== false ? 'active' : ''; ?>">
                        <a href="addmition.php"><span class="fa-solid fa-book-open mr-3"></span> Addmition</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'home_slider.php') !== false ? 'active' : ''; ?>">
                        <a href="home_slider.php"><span class="fa-solid fa-book-open mr-3"></span> Home slider</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'event.php') !== false ? 'active' : ''; ?>">
                        <a href="event.php"><span class="fa fa-calendar mr-3"></span> Event</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'reviews.php') !== false ? 'active' : ''; ?>">
                        <a href="reviews.php"><span class="fa fa-star mr-3"></span> Reviews</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'athletics.php') !== false ? 'active' : ''; ?>">
                        <a href="athletics.php"><span class="fa fa-heart mr-3"></span> Athletics</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'faculty.php') !== false ? 'active' : ''; ?>">
                        <a href="faculty.php"><span class="fa fa-suitcase mr-3"></span> Faculty</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'gallery.php') !== false ? 'active' : ''; ?>">
                        <a href="gallery.php"><span class="fa fa-photo mr-3"></span> Gallery</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'portfolio.php') !== false ? 'active' : ''; ?>">
                        <a href="portfolio.php"><span class="fa fa-book mr-3"></span> Portfolio</a>
                    </li>
                    <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'contact.php') !== false ? 'active' : ''; ?>">
                        <a href="contact.php"><span class="fa fa-paper-plane mr-3"></span> Contacts</a>
                    </li>
                    <?php 
                    if ($admins_role == 'admin') {
                    ?>
                        <li class=" <?php echo strpos($_SERVER['REQUEST_URI'], 'users.php') !== false ? 'active' : ''; ?>">
                            <a href="users.php"><span class="fa fa-user mr-3"></span> Users</a>
                        </li>
                    <?php
                    }
                    ?>
                </ul>

                <div class="user-info">
                    <?php if ($user_name): ?>
                        <div class="user-box d-flex align-items-center">
                            <img src="images/<?php echo htmlspecialchars($img_path); ?>" alt="User Image" class="user-img">
                            <div class="user-details ml-3">
                                <h5 class="user-name"><?php echo htmlspecialchars($user_name); ?></h5>
                                <a href="php/logout.php" class="btn btn-logout">Logout</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                

            </div>
        </nav>

        
