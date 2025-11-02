<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student Courses</title>
    <link rel="stylesheet" href="style.css"><!--connects to css-->
</head>
<body>
<header>
    <h1>Administrator Portal</h1>
</header>

<main>
    <section class="welcome">
        <h2>Registered Courses per Student</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:15px;"><!--table created-->
            <tr style="background-color:#003366; color:white;"><!--header row and style -->
                <th style="padding:10px;">Full Name</th>
                <th style="padding:10px;">Username</th>
                <th style="padding:10px;">Course</th>
                <th style="padding:10px;">Status</th>
            </tr>
            <!--while loop to fetch all data -->
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr><!--creates new table row for each student-->
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['full_name']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['username']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['course_code'] . ' - ' . $row['course_name']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['status']; ?></td>
                </tr>
            <?php endwhile; ?><!--end of while loop-->
        </table>
        <!--redirects to admin page-->
        <p style="margin-top:15px;">
            <a href="admin_page.php" class="btn">Back to Admin Page</a>
        </p>
    </section>
</main>
</body>
</html>