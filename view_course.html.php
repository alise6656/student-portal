<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Registered Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>My Registered Courses</h1><!--header text -->
    </header>

    <main>
        <section class="welcome">
            <h2>Courses You Are Registered For</h2><!--header text -->
            <!--checks if student is registered for courses-->
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <table><!--creates the table-->
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!--loops through each row -->
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <!--output for each row-->
                                <td><?= $row['course_code']; ?></td>
                                <td><?= $row['course_name']; ?></td>
                                <td><?= $row['status']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
             <!--link back to student page-->                  
            <p style="margin-top:15px;">
                <a href="student_page.php">Back to Student Page</a>
            </p>
        </section>
    </main>
</body>
</html>