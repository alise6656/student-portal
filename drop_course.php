<?php
session_start();//session starts
include('db_student.php');//Database connect

// Redirect to login if not logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.html.php');
    exit();
}
//stores studentid 
$student_id = $_SESSION['student_id'];

// checks if form has been submitted via post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = $_POST['course_id'];//gets course id from form

    // Update registration to Dropped
    $update_sql = "UPDATE registrations 
                   SET status = 'Dropped' 
                   WHERE student_id = '$student_id' 
                   AND course_id = '$course_id'
                   AND status != 'Dropped'";//only updates rows that arent dropped
    mysqli_query($conn, $update_sql);//runs the query

    // Redirect to student page
    mysqli_close($conn);//closes connection
    header('Location: student_page.php');
    exit();
}

// show active courses in the dropdown
//joins two tables to get course information as well as registration
//fetchs registration to what student is currenntly log in
$sql = "SELECT registrations.registration_id, course.course_id, course.course_code, course.course_name
FROM registrations
JOIN course ON registrations.course_id = course.course_id
WHERE registrations.student_id = '$student_id' 
AND registrations.status != 'Dropped'";//only includes course that arent dropped
$result = mysqli_query($conn, $sql);

// Store results in an array to pass to html
$courses = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {//loops through query results
        $courses[] = $row;
    }
}

mysqli_close($conn);//connection close

// Include the html page
include('drop_course.html.php');
?>