<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Campus Event Board</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../JS/login.js" defer></script>
</head>

<body onload="makeCaptcha()">
    <div class="container">
        <div class="banner">
            <img src="../Image/Campus Event Board Banner.png" alt="Campus Event Board Banner">
        </div>

        <nav class="topnav">
            <a href="Login.php" class="active">Login</a>
            <a href="Registration.php">Registration</a>
            <a href="ReviewEvent.php">Review Events</a>
            <a href="AddEvent.php">Add Event</a>
            <a href="AddUser.php">Add User</a>
            <a href="Notice.php">Notice</a>
        </nav>

        <h2>Admin Login</h2>

        <form class="login-form" method="post" action="" onsubmit="return validateAdminLogin()" onreset="clearAllErrors(); makeCaptcha();">

            <fieldset>
                <legend>Admin Sign In</legend>

                <table>
                    <tr>
                        <td>
                            <label for="AdminID">Admin ID :</label>
                        </td>
                        <td>
                            <input type="text" id="AdminID" name="AdminID" placeholder="Example: ADM-1234" value="<?php echo htmlspecialchars($AdminID); ?>">
                            <p class="error" id="AdminIDError"><?php echo $AdminIDError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Password">Password :</label>
                        </td>
                        <td>
                            <input type="password" id="Password" name="Password" placeholder="Enter Your Password" value="<?php echo htmlspecialchars($Password); ?>">

                            <label class="choice">
                                <input type="checkbox" onclick="togglePassword('Password', this)">
                                Show Password
                            </label>

                            <p class="error" id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label>Security Check :</label>
                        </td>
                        <td>
                            <p id="CaptchaQuestion"></p>

                            <input type="number" id="Captcha" placeholder="Enter Your Answer">

                            <button type="button" class="refresh-btn" onclick="makeCaptcha()">
                                New Question
                            </button>

                            <p class="error" id="CaptchaError"></p>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>
                            <label class="choice">
                                <input type="checkbox" id="Remember" name="Remember" <?php if($Remember) echo "checked"; ?>>
                                Remember Me
                            </label>
                        </td>
                    </tr>
                </table>

            </fieldset>

            <p id="ResultText" class="<?php echo $ResultClass; ?>"><?php echo $Message; ?></p>

            <div class="button-area">
                <input type="submit" id="submit" value="Login">
                <input type="reset" id="reset" value="Reset">
            </div>

            <p class="register-link">
                New Admin? <a href="Registration.php">Register Here</a>
            </p>

        </form>

        <footer>
            <p>Campus Event Board | Admin Portal</p>
        </footer>

    </div>
</body>
</html>
