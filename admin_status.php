<?php
session_start();//starts session
include('db_student.php');//Connects to database

// Fetch all registrations
$sql = "SELECT r.registration_id, s.full_name, s.username, c.course_code, c.course_name, r.status
        FROM registrations r
        JOIN student s ON r.student_id = s.student_id
        JOIN course c ON r.course_id = c.course_id
        ORDER BY r.status ASC, s.full_name ASC";

$result = mysqli_query($conn, $sql);
$registrations = mysqli_fetch_all($result, MYSQLI_ASSOC);//fetchs all rows in an array
mysqli_close($conn);//close database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Administrator Page</h1>
</header>

<main>
    <section class="welcome">
        <h2>Course Registrations</h2>

        <table><!--creates table and makes th each column in header-->
            <tr>
                <th>Student</th>
                <th>Username</th>
                <th>Course</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            if ($registrations) {
                foreach ($registrations as $row) { // loops through each registration row
                    echo "<tr>
                            <td>" . $row['full_name'] . "</td>
                            <td>" . $row['username'] . "</td>
                            <td>" . $row['course_code'] . ' - ' . $row['course_name'] . "</td>
                            <td>" . $row['status'] . "</td>
                            <td>";
                    // condition buttons done in a form using POST to admin_update.php
                    if ($row['status'] == 'Pending') {
                        echo "<form action='admin_update.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='registration_id' value='{$row['registration_id']}'>
                                <input type='hidden' name='action' value='Approve'>
                                <button class='btn'>Approve</button>
                              </form>
                              <form action='admin_update.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='registration_id' value='{$row['registration_id']}'>
                                <input type='hidden' name='action' value='Reject'>
                                <button class='btn' style='background-color:#cc0000;'>Reject</button>
                              </form>";
                    } else {
                        echo "<em>{$row['status']}</em>";
                    }
                    echo "</td></tr>"; // closing table row
                }
            }
            ?>
        </table>

        <p><a href="admin_page.php">Back to Admin Page</a></p><!--click this to go to admin page-->
    </section>
</main>
</body>
</html>