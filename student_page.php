<?php
session_start(); //  Start session at the very top
include('db_student.php');//connects to database

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.html.php');//if not login then redirects
    exit();
}

$student_id = $_SESSION['student_id'];//student id from the session
// Fetch student info selects the full name where the student id matches
$sql = "SELECT full_name FROM student WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $sql);//executes the query above

if ($result && mysqli_num_rows($result) === 1) {//checks if successful and if something was returned
    $student = mysqli_fetch_assoc($result);
    $full_name = $student['full_name'];//stores the student full name
 
} 
include('studentpage.html.php');
mysqli_close($conn);//close database
?>