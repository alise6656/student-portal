<?php
session_start(); // Start session
include('db_student.php'); // Connect to database

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // If the form was submitted via POST

    $Username = $_POST['Username'];
    $Password = $_POST['password'];

    // Find admin by username
    $sql = "SELECT * FROM administrator WHERE username = '$Username'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // Check password matches
        if ($Password === $row['password']) {
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['username'] = $row['username'];

            mysqli_close($conn);
            header('Location: admin_page.php'); // Redirect to admin page if successfull
            exit();
        }
    }

    // If login fails
    mysqli_close($conn);
    header('Location: admin_login.html.php');
    exit();

} else {
    // If accessed directly, go back to login
    header('Location: admin_login.html.php');
    exit();
}
?>

