<?php
session_start();//session starts
include('db_student.php');//Connects to database

// Ensure only admin can access
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html.php');
    exit();
}

// Fetch students ordered by student_id
$sql = "SELECT student_id, full_name, username, program, email FROM student ORDER BY student_id ASC";

$result = mysqli_query($conn, $sql);

include('admin_astudent.html.php'); // html file
mysqli_close($conn);
?>