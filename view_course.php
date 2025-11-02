<?php
session_start();//Session starts 
include('db_student.php');//connects to database

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.html.php');
    exit();
}
//stores student id
$student_id = $_SESSION['student_id'];

// Fetch courses that student is registered for
//joins registrations and course to get course detials and staus of registration
//from the student currently log in
$sql = "SELECT course.course_id, course.course_code, course.course_name, r.status 
        FROM registrations r
        JOIN course ON r.course_id = course.course_id
        WHERE r.student_id = '$student_id'
        ORDER BY course.course_name ASC";//orders alphabetically

$result = mysqli_query($conn, $sql);

// Include the HTML template
include('view_course.html.php');

mysqli_close($conn);
?>