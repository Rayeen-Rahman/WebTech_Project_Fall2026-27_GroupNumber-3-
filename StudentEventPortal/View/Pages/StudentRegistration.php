<?php
include "../../Controller/StudentRegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/student.css">

    <title>Student Registration</title>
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
        <h2>Create Your Account</h2>
        <p>Fill in your information to register as a student.</p>
    </section>

    <form method="post" action="" onsubmit="return validateStudentForm()">

        <div class="form-card">

            <div class="card-heading">
                <h3>Personal Details</h3>
                <p>Basic information about yourself</p>
            </div>

            <div class="form-grid">

                <div class="form-group">

                    <label for="StudentName">Full Name</label>

                    <input type="text" id="StudentName" name="Name"
                    value="<?php echo htmlspecialchars($Name); ?>">

                    <span id="NameError" class="error">
                        <?php echo $NameError; ?>
                    </span>

                </div>

                <div class="form-group">

                    <label for="StudentID">Student ID</label>

                    <input type="text" id="StudentID" name="StudentID"
                    value="<?php echo htmlspecialchars($StudentID); ?>"
                    oninput="checkUser()">

                    <span id="userresponse" class="error">
                        <?php echo $IDError; ?>
                    </span>

                </div>

                <div class="form-group">

                    <label for="StudentEmail">Email Address</label>

                    <input type="email" id="StudentEmail" name="Email"
                    value="<?php echo htmlspecialchars($Email); ?>">

                    <span id="EmailError" class="error">
                        <?php echo $EmailError; ?>
                    </span>

                </div>

                <div class="form-group">

                    <label for="StudentPhone">Phone Number</label>

                    <input type="tel" id="StudentPhone" name="Phone"
                    value="<?php echo htmlspecialchars($Phone); ?>">

                    <span id="PhoneError" class="error">
                        <?php echo $PhoneError; ?>
                    </span>

                </div>

                <div class="form-group full-width">

                    <label for="Department">Department</label>

                    <select id="Department" name="Department">

                        <option value="">Select Department</option>

                        <option value="CSE" <?php if ($Department == "CSE") echo "selected"; ?>>CSE</option>

                        <option value="EEE" <?php if ($Department == "EEE") echo "selected"; ?>>EEE</option>

                        <option value="BBA" <?php if ($Department == "BBA") echo "selected"; ?>>BBA</option>

                        <option value="English" <?php if ($Department == "English") echo "selected"; ?>>English</option>

                        <option value="LLB" <?php if ($Department == "LLB") echo "selected"; ?>>LLB</option>

                    </select>

                    <span id="DepartmentError" class="error">
                        <?php echo $DepartmentError; ?>
                    </span>

                </div>

            </div>

        </div>

        <div class="form-card">

            <div class="card-heading">
                <h3>Account Security</h3>
                <p>Create a password for your account</p>
            </div>

            <div class="form-grid">

                <div class="form-group">

                    <label for="Password">Password</label>

                    <input type="password" id="Password" name="Password">

                    <p class="hint">
                        At least 8 characters, uppercase, lowercase and number
                    </p>

                    <span id="PasswordError" class="error">
                        <?php echo $PasswordError; ?>
                    </span>

                </div>

                <div class="form-group">

                    <label for="ConfirmPassword">Confirm Password</label>

                    <input type="password" id="ConfirmPassword"
                    name="ConfirmPassword">

                    <span id="ConfirmError" class="error">
                        <?php echo $ConfirmError; ?>
                    </span>

                </div>

            </div>

        </div>

        <p id="ResultText">
            <?php echo htmlspecialchars($ResultText); ?>
        </p>

        <div class="form-buttons">

            <input type="submit" value="Register Now" id="submit">

            <input type="reset" value="Reset Form" id="reset">

        </div>

    </form>

    <p class="switch-text">
        Already have an account?
        <a href="StudentLogin.php">Login</a>
    </p>

</main>

<script src="../JS Validation/student.js"></script>

<script src="../JS/checkUser.js"></script>

</body>
</html>
