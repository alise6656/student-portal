<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Register</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS -->
</head>
<body>
    <header>
        <h1>Student Course Registration Portal</h1><!--header text -->
    </header>

    <main>
        <section class="register"><!--section for form for register-->
            <h2>Create an Account</h2>
            <!--using post method -->
            <form action="register.php" method="POST">
                <label for="Username">Username</label>
                <input type="text" name="Username" id="Username" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>

                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" required>

                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>

                <label for="program">Program</label>
                <input type="text" name="program" id="program" required>

                <button type="submit" class="btn">Register</button>
            </form>
        </section>
    </main>
</body>
</html>