<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . "/../../Controller/RegisControl.php";
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/Register.css">
    <script src="../JS/register.js" defer></script>

    <title>Student Registration</title>
</head>

<body>

    <div class="container">

        <div class="navbar">
            <h2>Event Board</h2>
            <div class="navlinks">
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="Register.php">Register</a>
            </div>
        </div>

        <div class="register-box">

            <h2>CREATE STUDENT ACCOUNT</h2>

            <?php if ($SuccessMessage != ""): ?>
                <div class="form-success">
                    <strong>Registration Successful!</strong><br>
                    <?php echo htmlspecialchars($SuccessMessage); ?>
                </div>
            <?php endif; ?>

            <?php if ($FormError != ""): ?>
                <p class="form-error"><?php echo htmlspecialchars($FormError); ?></p>
            <?php endif; ?>

            <form method="post" action="">

                <input type="text" id="FullName" name="FullName"
                    placeholder="Full name" value="<?php echo htmlspecialchars($FullName); ?>">
                <p id="NameError" class="error"><?php echo htmlspecialchars($NameError); ?></p>

                <input type="text" id="PhoneNumber" name="PhoneNumber"
                    placeholder="Phone Number" value="<?php echo htmlspecialchars($PhoneNumber); ?>">
                <p id="PhoneError" class="error"><?php echo htmlspecialchars($PhoneError); ?></p>

                <input type="email" id="Email" name="Email"
                    placeholder="Email" value="<?php echo htmlspecialchars($Email); ?>">
                <p id="EmailError" class="error"><?php echo htmlspecialchars($EmailError); ?></p>

                <input type="text" id="Username" name="Username"
                     placeholder="Username" value="<?php echo htmlspecialchars($Username); ?>">
                <p id="UsernameError" class="error"><?php echo htmlspecialchars($UsernameError); ?></p>

                
                <input type="password" id="Password" name="Password"
                    placeholder="Password">
                <p id="PasswordError" class="error"><?php echo htmlspecialchars($PasswordError); ?></p>

                <input type="password" id="ConfirmPassword" name="ConfirmPassword"
                    placeholder="Confirm password">
                <p id="ConfirmError" class="error"><?php echo htmlspecialchars($ConfirmError); ?></p>

                <input type="submit" id="submit" value="Register">

            </form>

            <p class="login-link">
                Already have an account? <a href="login.php">Login</a>
            </p>

        </div>

    </div>

</body>

</html>