<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS -->
</head>
<body>
    <header>
        <h1>Admin Course Registration Portal</h1><!--header text -->
    </header>

    <main>
       <section class="student">
            <h2>Admin Login</h2><!--header text -->

            <form action="admin_login.php" method="POST">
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