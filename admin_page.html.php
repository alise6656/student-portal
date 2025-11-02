<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrator Menu</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS -->
</head>
<body>
    <header>
        <h1>Administrator Portal</h1><!--header text-->
    </header>

    <main>
        <section class="welcome">
            <h2>Welcome,  <?php echo $full_name; ?></h2>
            <p>
                You are logged in as an administrator.  
                From here you can manage courses, view students, and approve registrations.
            </p>

            <div class="buttons">
                <a href="admin_course.php" class="btn">Add New Course</a><!--links to admin_course.php-->
                <a href="admin_astudent.php" class="btn">View All Students</a><!--links to admin_astudent.php-->
                <a href="admin_status.php" class="btn">Approve or Reject Course Registrations</a><!--links to admin_status.php-->
                <a href="admin_cstudent.php" class="btn">View Registered Courses per Student</a><!--links to admin_cstudent.php-->
                <a href="logout.php" class="btn">Logout</a><!--links to logout.php-->
            </div>
        </section>
    </main>
</body>
</html>