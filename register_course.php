<?php
session_start();//  Start session at the very top
include('db_student.php');//Database connection

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.html.php');//if not redirects back to login page
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_SESSION['student_id'];//gets student id from session
    $course_id = $_POST['course_id'];//gets course id from session 

    // Check if student already registered for this course
    $check_sql = "SELECT * FROM registrations 
                  WHERE student_id = '$student_id' 
                  AND course_id = '$course_id'";
     $check_sql = "SELECT * FROM registrations WHERE student_id = '$student_id' AND course_id = '$course_id'";
    $check_result = mysqli_query($conn, $check_sql);//runs the query

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        // Already registered and it will print in error a message
        header("Location: register_course.html.php?error=" . urlencode("You are already registered for this course."));
        exit();
    }

    // Insert new registration with default status Pending
    $insert_sql = "INSERT INTO registrations (student_id, course_id, status) 
                   VALUES ('$student_id', '$course_id', 'Pending')";
 if (mysqli_query($conn, $insert_sql)) {
        header("Location: register_course.html.php?success=" . urlencode("Course registration pending."));//in url it should output this if it was successful
        exit();//if success the URL will print the message
    } else {
        header("Location: register_course.html.php?error=" . urlencode("Registration failed: " . mysqli_error($conn)));//in url it should output this if it fails
        exit();//if its fails URL will print message
    }
} else {
    header('Location: register_course.html.php');
    exit();
}
mysqli_close($conn);//close connection
?>