<?php
session_start();//Session start
include('db_student.php');//Connects to database

// Ensure only admin can access
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html.php');
    exit();
}

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['course_code'];
    $name = $_POST['course_name'];
    $desc = $_POST['description'];
    $credits = $_POST['credits'];
    $lecturer = $_POST['lecturer'];

    // inserts into course table
    $sql = "INSERT INTO course (course_code, course_name, description, credits, lecturer)
            VALUES ('$code', '$name', '$desc', '$credits', '$lecturer')";
}
mysqli_close($conn);
include('admin_course.html.php');
?>