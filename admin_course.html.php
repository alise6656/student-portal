<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Administrator Portal</h1><!--header text-->
</header>

<main>
    <section class="register">
          <h2>Add New Course</h2><!--header text-->
            <!--form is sent via post method-->
        <form action="admin_course.php" method="POST">
            <label for="course_code">Course Code</label>
            <input type="text" id="course_code" name="course_code" required>

            <label for="course_name">Course Name</label>
            <input type="text" id="course_name" name="course_name" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"></textarea>

            <label for="credits">Credits</label>
            <input type="number" id="credits" name="credits" min="1" max="10" required>

            <label for="lecturer">Lecturer</label>
            <input type="text" id="lecturer" name="lecturer" required>

            <button type="submit" class="btn">Add Course</button>
        </form>

         <p style="margin-top:15px;"><!--link back to admin page-->
            <a href="admin_page.php" >Back to Admin Page</a>
        </p>
    </section>
</main>
</body>
</html>