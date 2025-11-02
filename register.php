<?php
// Connect to the database
include('db_register.php');

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get values from the form
    $Username = $_POST['Username'];
    $Password = $_POST['password'];
    $ConfirmPassword = $_POST['confirm_password'];
    $FullName = $_POST['full_name'];
    $Email = $_POST['email'];
    $Program = $_POST['program'];

    // Check if passwords match
    if ($Password != $ConfirmPassword) {
        die("Passwords do not match TRY AGIAN");
    }
    // Build SQL query to insert data into the table
      $sql = "INSERT INTO student (username, password, full_name, email, program)
            VALUES ('$Username', '$Password', '$FullName', '$Email', '$Program')";


    // Execute query and handle errors
    if (!mysqli_query($conn, $sql)) {
        die("An Error in the SQL Query: " . mysqli_error($conn));
    }

    // Close connection
    mysqli_close($conn);

    // Redirect back to the home with a successful message
    header('Location: home.html?success');
exit();
} else {
    // If accessed directly, go back to the form
    header('Location: register.html.php');
    exit();
}
?>