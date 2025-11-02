<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Page</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS -->
</head>
<body>
    <header>
        <h1>Student Course Registration Portal</h1><!--header for  page -->
    </header>

  <main>
        <section class="welcome">
            <!--message that inserts student full name from the php page-->
            <h2>Welcome, <?php echo $full_name; ?>!</h2>
            <p>
                You are now logged in to your Student Page.  
                In this page you can register for courses, view your current courses, or drop a course.
            </p>

            <div class="buttons"><!--buttons -->
                <a href="register_course.php" class="btn">Register for a Course</a><!--links to register_course.php-->
                <a href="view_course.php" class="btn">View My Courses</a><!--links to view_course.php-->
                <a href="drop_course.php" class="btn">Drop a Course</a><!--links to drop_course.php-->
                <a href="logout.php" class="btn">Logout</a><!--links to logout.php-->
            </div>
        </section>
    </main>
</body>
</html>