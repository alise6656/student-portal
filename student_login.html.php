<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS -->
</head>
<body>
    <header>
        <h1>Student Course Registration Portal</h1><!--header text -->
    </header>

    <main>
       <section class="student">
            <h2>Student Login</h2>
                <!--using post method -->
            <form action="student_login.php" method="POST">
                <label for="Username">Username</label>
                <input type="text" name="Username" id="Username" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>

                <button type="submit" class="btn">Login</button>
            </form>
        </section>
    </main>
</body>
</html>