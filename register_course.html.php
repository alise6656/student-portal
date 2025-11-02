<?php
session_start();//  Start session 
include('db_student.php');//Datbase connection

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.html.php');
    exit();
}

// Fetch all available course from course table and orders then by ascending order
$sql = "SELECT * FROM course ORDER BY course_name ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register for a Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Student Course Registration Portal</h1><!--header text -->
    </header>

    <main>
        <section class="welcome">
            <h2>Register for a Course</h2>
            <!--using post method -->
            <form action="register_course.php" method="POST">
                <label for="course_id">Select a Course:</label><!--course id is the name that will be recieve from post -->
                <select name="course_id" id="course_id" required><!--user must select a course before submitting-->
                    <option value="">-- Choose a Course --</option>
                    <?php
                    //result holds list of all course fetch from earlier
                    if ($result && mysqli_num_rows($result) > 0) {//checks if there is course avaible
                        while ($row = mysqli_fetch_assoc($result)) {//fetchs each course in a array inside a while loop
                            //makes new option for each course inside the loop
                            echo "<option value='{$row['course_id']}'>
                                {$row['course_code']} - {$row['course_name']}
                            </option>";
                        }
                    } 
                    ?>
                </select>
                <button type="submit" class="btn">Register</button>
            </form>

            <p style="margin-top:15px;">
                <a href="student_page.php">Back to Student Page</a><!--goes back to student page if click on it -->
            </p>
        </section>
    </main>
      
</body>
</html>

<?php mysqli_close($conn); ?>