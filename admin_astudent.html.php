<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Administrator Portal</h1>
</header>

<main>
    <section class="welcome">
        <h2>All Registered Students</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:15px;"><!--creates table -->
            <tr style="background-color:#003366; color:white;"><!--adds colour and tr is for column headers-->
                <th style="padding:10px;">ID</th>
                <th style="padding:10px;">Full Name</th>
                <th style="padding:10px;">Username</th>
                <th style="padding:10px;">Program</th>
                <th style="padding:10px;">Email</th>
            </tr>
            <!--fetching data from database and the while loop repeats until all rows are display-->
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['student_id']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['full_name']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['username']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['program']; ?></td>
                    <td style="padding:8px; border:1px solid #ccc;"><?php echo $row['email']; ?></td>
                </tr>
            <?php endwhile; ?><!--end of while loop-->
        </table><!--table ending-->
        <!--links to go back to admin page-->
        <p style="margin-top:15px;">
            <a href="admin_page.php" >Back to Admin Page</a>
        </p>
    </section>
</main>
</body>
</html>