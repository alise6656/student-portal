<?php
session_start();//session starts
include('db_student.php');//Connects to database
//checks if admin exist if not redirects to admin login page
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html.php');
    exit();
}
//fetchs all course registration along with student and course information
//orders by student id
$sql = "SELECT s.full_name, s.username, c.course_code, c.course_name, r.status
        FROM registrations r
        JOIN student s ON r.student_id = s.student_id
        JOIN course c ON r.course_id = c.course_id
        ORDER BY s.full_name, c.course_code";
$result = mysqli_query($conn, $sql);

include('admin_cstudent.html.php');//html file
mysqli_close($conn);//close database
?>