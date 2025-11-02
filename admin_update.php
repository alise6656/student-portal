<?php
session_start();
include('db_student.php');

// Make sure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html.php');
    exit();
}

// Make sure the form was submitted properly
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration_id = $_POST['registration_id'];
    $action = $_POST['action'];

    // Decide what status to set
    if ($action === 'Approve') {
        $status = 'Approved';
    } elseif ($action === 'Reject') {
        $status = 'Rejected';
    } else {
        // Invalid action
        header('Location: admin_status.php');
        exit();
    }

    // Update registration record
    $sql = "UPDATE registrations 
            SET status = '$status' 
            WHERE registration_id = '$registration_id'";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to admin dashboard after success
        header('Location: admin_status.php');
        exit();
    } else {
        // If query fails, show error
        die("SQL Error: " . mysqli_error($conn));
    }
} else {
    // If accessed directly, go back to admin dashboard
    header('Location: admin_status.php');
    exit();
}

mysqli_close($conn);
?>