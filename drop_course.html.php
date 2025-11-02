<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drop a Course</title>
    <link rel="stylesheet" href="style.css"><!--connects to css-->
</head>
<body>
    <header>
        <h1>Student Course Registration Portal</h1><!--header text-->
    </header>

    <main>
        <section class="welcome">
            <h2>Drop a Course</h2>
            <!--using post method-->
            <form action="drop_course.php" method="POST">
                <label for="course_id">Select a Course to Drop:</label>
                <select name="course_id" id="course_id" required><!--required ensure student must pick one -->
                    <option value="">-- Choose a Course --</option><!--first option is placeholder-->
                    <?php if (!empty($courses)): ?><!--checks if the course array has values-->
                        <?php foreach ($courses as $course): ?><!--loops through each course for every student-->
                            <option value="<?= $course['course_id'] ?>"><!--sets value to identify which course to drop-->
                                <?= $course['course_code'] ?> - 
                                <?= $course['course_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                    <!--submits for-->
                <button type="submit" class="btn">Drop Course</button>
            </form>
                <!--redirects to student page -->
            <p style="margin-top:15px;">
                <a href="student_page.php">Back to Student Page</a>
            </p>
        </section>
    </main>
</body>
</html>

