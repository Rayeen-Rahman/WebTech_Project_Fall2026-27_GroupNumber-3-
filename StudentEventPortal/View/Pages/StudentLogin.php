<?php
include "../../Controller/StudentLoginController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/student.css">

    <title>Student Login</title>
</head>

<body>

<header class="header">
    <h1>Student Event Portal</h1>
    <p>Join events and explore new opportunities</p>
</header>

<nav class="topnav">
    <a href="StudentLogin.php">Login</a>
    <a href="StudentRegistration.php">Registration</a>
    <a href="StudentEvent.php">Browse Events</a>
</nav>

<main>

    <section class="page-heading">
        <h2>Welcome Back</h2>
        <p>Login to your student account.</p>
    </section>

    <div class="form-card login-card">

        <div class="card-heading">
            <h3>Student Login</h3>
        </div>

        <form method="post" action="" onsubmit="return loginStudent()">

            <div class="form-group">

                <label for="LoginID">Student ID</label>

                <input type="text" id="LoginID" name="StudentID"
                value="<?php echo htmlspecialchars($StudentID); ?>">

                <span id="LoginIDError" class="error">
                    <?php echo $IDError; ?>
                </span>

            </div>

            <div class="form-group">

                <label for="LoginPassword">Password</label>

                <input type="password" id="LoginPassword" name="Password">

                <span id="LoginPasswordError" class="error">
                    <?php echo $PasswordError; ?>
                </span>

            </div>

            <div class="form-group">

                <input type="checkbox" id="remember_me" name="remember_me"
                <?php if ($Remember) echo "checked"; ?>>

                <label for="remember_me">Remember Me</label>

            </div>

            <p id="LoginResult" class="failed">
                <?php echo htmlspecialchars($LoginMessage); ?>
            </p>

            <div class="form-buttons">

                <input type="submit" value="Login" id="submit">

                <input type="reset" value="Reset" id="reset">

            </div>

        </form>

    </div>

    <p class="switch-text">
        Don't have an account?
        <a href="StudentRegistration.php">Register</a>
    </p>

</main>

<script src="../JS Validation/student.js"></script>

</body>
</html>
