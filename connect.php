<?php
$servername = "localhost"; // or the name of your server (for local use 'localhost')
$username = "root"; // replace with your MySQL username
$password = ""; // replace with your MySQL password
$dbname = "hns_school"; // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
