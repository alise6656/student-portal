<?php
session_start(); //  Start session at the very top
include('db_student.php'); // Connect to the database

if ($_SERVER['REQUEST_METHOD'] == 'POST') { //checks if the form has been submitted from post method
    $Username = $_POST['Username'];
    $Password = $_POST['password'];
    //gets the username and password from the form 

    // Look for the user in the student table
    $sql = "SELECT * FROM student WHERE username = '$Username'";
    $result = mysqli_query($conn, $sql); //executes the query 

    // Check if user is in table
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result); //fetches the user data 
        if ($Password === $row['password']) { //checks the passwords match
            $login_success = true; //if matches then login success

            //stores user info into a session
            $_SESSION['student_id'] = $row['student_id'];
            $_SESSION['username'] = $row['username'];

            mysqli_close($conn);//closes database
            header('Location: student_page.php'); //once login directs to the student page 
            exit();
        }
    }

    // If login fails either username or password wrong
    mysqli_close($conn);
    header('Location: student_login.html.php?error=' . urlencode('Invalid username or password.'));
    exit();

} else {
    // If accessed directly, go back to the form
    header('Location: student_login.html.php');
    exit();
}
?>
