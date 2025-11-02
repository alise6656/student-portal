<?php
session_start(); // Start session 
include('db_student.php'); // Connect to database

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html.php'); // Redirect if not logged in
    exit();
}

$admin_id = $_SESSION['admin_id']; // Get admin ID from session

// Fetch admin info from database
$sql = "SELECT full_name FROM administrator WHERE admin_id = '$admin_id'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) === 1) { // Check if a row was returned
    $admin = mysqli_fetch_assoc($result);
    $full_name = $admin['full_name']; // Use the full name directly
} 

// Include the HTML template
include('admin_page.html.php');

mysqli_close($conn); // Close database connection