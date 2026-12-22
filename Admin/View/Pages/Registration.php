<?php
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration | Campus Event Board</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../JS/registration.js" defer></script>
</head>

<body>
    <div class="container">
        <div class="banner">
            <img src="../Image/Campus Event Board Banner.png" alt="Campus Event Board Banner">
        </div>

        <nav class="topnav">
            <a href="Login.php">Login</a>
            <a href="Registration.php" class="active">Registration</a>
            <a href="ReviewEvent.php">Review Events</a>
            <a href="AddEvent.php">Add Event</a>
            <a href="AddUser.php">Add User</a>
            <a href="Notice.php">Notice</a>
        </nav>

        <h2>Admin Registration</h2>

        <form class="registration-form" method="post" action="" onsubmit="return validateRegistration()" onreset="clearAllErrors()">

            <fieldset>
                <legend>Admin Information</legend>
                <table>
                    <tr>
                        <td><label for="FullName">Full Name :</label></td>
                        <td>
                            <input type="text" id="FullName" name="FullName" placeholder="Enter Your Name" value="<?php echo htmlspecialchars($FullName); ?>">
                            <p class="error" id="FullNameError"><?php echo $FullNameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="AdminID">Admin ID :</label></td>
                        <td>
                            <input type="text" id="AdminID" name="AdminID" placeholder="Example: ADM-1234" value="<?php echo htmlspecialchars($AdminID); ?>">
                            <p class="error" id="AdminIDError"><?php echo $AdminIDError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Email">Email :</label></td>
                        <td>
                            <input type="text" id="Email" name="Email" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($Email); ?>">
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
                        <td><label>Gender :</label></td>
                        <td>
                            <label class="choice"><input type="radio" name="Gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male</label>
                            <label class="choice"><input type="radio" name="Gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female</label>
                            <label class="choice"><input type="radio" name="Gender" value="Other" <?php if($Gender == "Other") echo "checked"; ?>> Other</label>
                            <p class="error" id="GenderError"><?php echo $GenderError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Admin Role & Permissions</legend>
                <table>
                    <tr>
                        <td><label for="AdminRole">Admin Role :</label></td>
                        <td>
                            <select id="AdminRole" name="AdminRole">
                                <option value="">Select Role</option>
                                <option value="Main Admin" <?php if($AdminRole == "Main Admin") echo "selected"; ?>>Main Admin</option>
                                <option value="Event Admin" <?php if($AdminRole == "Event Admin") echo "selected"; ?>>Event Admin</option>
                                <option value="User Admin" <?php if($AdminRole == "User Admin") echo "selected"; ?>>User Admin</option>
                            </select>
                            <p class="error" id="AdminRoleError"><?php echo $AdminRoleError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Permissions :</label></td>
                        <td>
                            <label class="choice"><input type="checkbox" name="Permission[]" value="Manage Events" <?php if(in_array("Manage Events", $Permissions)) echo "checked"; ?>> Review Events</label>
                            <label class="choice"><input type="checkbox" name="Permission[]" value="Manage Users" <?php if(in_array("Manage Users", $Permissions)) echo "checked"; ?>> Add Users</label>
                            <label class="choice"><input type="checkbox" name="Permission[]" value="Manage Organizers" <?php if(in_array("Manage Organizers", $Permissions)) echo "checked"; ?>> Add Events</label>
                            <label class="choice"><input type="checkbox" name="Permission[]" value="View Reports" <?php if(in_array("View Reports", $Permissions)) echo "checked"; ?>> Notice</label>
                            <p class="error" id="PermissionError"><?php echo $PermissionError; ?></p>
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
                            <input type="text" id="Username" name="Username" placeholder="Enter Username" value="<?php echo htmlspecialchars($Username); ?>" oninput="checkUser()" autocomplete="off">
                            <p class="error" id="UsernameError"><?php echo $UsernameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password :</label></td>
                        <td>
                            <input type="password" id="Password" name="Password" placeholder="Enter Password" autocomplete="new-password">
                            <p class="error" id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password :</label></td>
                        <td>
                            <input type="password" id="ConfirmPassword" name="ConfirmPassword" placeholder="Confirm Password" autocomplete="new-password">
                            <p class="error" id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <p id="ResultText" class="<?php echo $ResultClass; ?>"><?php echo $ResultMessage; ?></p>

            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset">

            <p class="register-link">
                Already have an account? <a href="Login.php">Login Here</a>
            </p>

        </form>

        <footer>
            <p>Campus Event Board | Admin Portal</p>
        </footer>

    </div>
</body>
</html>
