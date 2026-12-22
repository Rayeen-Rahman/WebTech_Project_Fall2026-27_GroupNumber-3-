<?php
include "../../Controller/AddUserController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | Campus Event Board</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../JS/add-user.js" defer></script>
</head>

<body>
    <div class="container">
        <div class="banner">
            <img src="../Image/Campus Event Board Banner.png" alt="Campus Event Board Banner">
        </div>

        <nav class="topnav">
            <a href="Login.php">Login</a>
            <a href="Registration.php">Registration</a>
            <a href="ReviewEvent.php">Review Events</a>
            <a href="AddEvent.php">Add Event</a>
            <a href="AddUser.php" class="active">Add User</a>
            <a href="Notice.php">Notice</a>
        </nav>

        <h2>Add User</h2>
        <p style="text-align: center;">Logged in as: <strong><?php echo htmlspecialchars($LoggedInAdmin); ?></strong></p>

        <form class="add-user-form" method="post" action="" onsubmit="return validateUser()" onreset="clearAllErrors()">

            <fieldset>
                <legend>User Information</legend>
                <table>
                    <tr>
                        <td><label for="FullName">Full Name :</label></td>
                        <td>
                            <input type="text" id="FullName" name="FullName" placeholder="Enter Full Name" value="<?php echo htmlspecialchars($FullName); ?>">
                            <p class="error" id="FullNameError"><?php echo $FullNameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserID">User ID :</label></td>
                        <td>
                            <input type="text" id="UserID" name="UserID" placeholder="Example: USR-1234" value="<?php echo htmlspecialchars($UserID); ?>">
                            <p class="error" id="UserIDError"><?php echo $UserIDError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Email">Email :</label></td>
                        <td>
                            <input type="text" id="Email" name="Email" placeholder="Enter Email Address" value="<?php echo htmlspecialchars($Email); ?>">
                            <p class="error" id="EmailError"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Phone">Phone :</label></td>
                        <td>
                            <input type="text" id="Phone" name="Phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                            <p class="error" id="PhoneError"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserType">User Type :</label></td>
                        <td>
                            <select id="UserType" name="UserType">
                                <option value="">Select User Type</option>
                                <option value="Organizer" <?php if($UserType == "Organizer") echo "selected"; ?>>Organizer</option>
                                <option value="Student" <?php if($UserType == "Student") echo "selected"; ?>>Student</option>
                            </select>
                            <p class="error" id="UserTypeError"><?php echo $UserTypeError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Account Information</legend>
                <table>
                    <tr>
                        <td><label for="Username">Username :</label></td>
                        <td>
                            <input type="text" id="Username" name="Username" placeholder="Enter Username" value="<?php echo htmlspecialchars($Username); ?>" oninput="checkUsername()">
                            <p class="error" id="UsernameError"><?php echo $UsernameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password :</label></td>
                        <td>
                            <input type="password" id="Password" name="Password" placeholder="Enter Password">
                            <p class="error" id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password :</label></td>
                        <td>
                            <input type="password" id="ConfirmPassword" name="ConfirmPassword" placeholder="Confirm Password">
                            <p class="error" id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <p id="ResultText" class="<?php echo ($Message != "") ? "success" : ""; ?>"><?php echo htmlspecialchars($Message); ?></p>

            <input type="submit" id="submit" value="Add User">
            <input type="reset" id="reset" value="Reset">

        </form>

        <footer>
            <p>Campus Event Board | Admin Portal</p>
        </footer>

    </div>
</body>
</html>
