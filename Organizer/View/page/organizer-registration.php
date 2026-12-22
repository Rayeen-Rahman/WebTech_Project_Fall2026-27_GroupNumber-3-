<?php
include "../../Controller/organizer-registration-controller.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Organizer Registration</title>

    <link rel="stylesheet" href="../css/style.css?v=<?php echo filemtime('../css/style.css'); ?>">
    <script src="../js/checkOrganizer.js" defer></script>
    <script src="../js/checkEmail.js" defer></script>
    <script src="../js/checkPhone.js" defer></script>
</head>

<body>

    <div class="header">
        <img src="../image/organizer-banner.png"
             alt="Campus Event Board"
             class="header-image">

        <div class="header-text">
            <h1>Campus Event Board</h1>
            <h2>Organizer Registration</h2>
        </div>
    </div>

    <nav class="org-nav">
        <a href="organizer-login.php">Login</a>
        <a href="organizer-registration.php">Registration</a>
        <a href="organizer-create-events.php">Create Event</a>
        <a href="organizer-manage-my-events.php">My Events</a>
        <a href="organizer-view-registrations.php">Registrations</a>
        <a href="organizer-cancel-events.php">Cancel Event</a>
    </nav>

    <main class="registration-container">

        <div class="registration-heading">
            <h2>Join as an Organizer</h2>
            <p>Register your club or organization</p>
        </div>

        <form id="RegisterForm" method="post" action="">

            <fieldset>
                <legend>Organization Details</legend>

                <div class="form-group">
                    <label for="ClubName">Club / Organization Name</label>

                    <input type="text"
                           id="ClubName"
                           name="ClubName"
                           placeholder="Enter organization name"
                           value="<?php echo htmlspecialchars($ClubName); ?>">

                    <span class="error" id="ClubNameError">
                        <?php echo $ClubNameError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="OrganizerID">Organizer ID</label>

                    <input type="text"
                           id="OrganizerID"
                           name="OrganizerID"
                           placeholder="Enter organizer ID"
                           onblur="checkOrganizer()"
                           value="<?php echo htmlspecialchars($OrganizerID); ?>">

                    <span class="error" id="OrganizerIDError">
                        <?php echo $OrganizerIDError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="Department">Department</label>

                    <select id="Department" name="Department">
                        <option value="">Select Department</option>

                        <option value="CSE" <?php if($Department == "CSE") echo "selected"; ?>>CSE</option>
                        <option value="EEE" <?php if($Department == "EEE") echo "selected"; ?>>EEE</option>
                        <option value="BBA" <?php if($Department == "BBA") echo "selected"; ?>>BBA</option>
                        <option value="English" <?php if($Department == "English") echo "selected"; ?>>English</option>
                        <option value="Other" <?php if($Department == "Other") echo "selected"; ?>>Other</option>
                    </select>

                    <span class="error" id="DepartmentError">
                        <?php echo $DepartmentError; ?>
                    </span>
                </div>
            </fieldset>

            <fieldset>
                <legend>Contact Information</legend>

                <div class="form-group">
                    <label for="ContactName">Contact Person Name</label>

                    <input type="text"
                           id="ContactName"
                           name="ContactName"
                           placeholder="Enter contact name"
                           value="<?php echo htmlspecialchars($ContactName); ?>">

                    <span class="error" id="ContactNameError">
                        <?php echo $ContactNameError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="Email">Email Address</label>

                    <input type="email"
                           id="Email"
                           name="Email"
                           placeholder="Enter email"
                           onblur="checkEmail()"
                           value="<?php echo htmlspecialchars($Email); ?>">

                    <span class="error" id="EmailError">
                        <?php echo $EmailError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="Phone">Phone Number</label>

                    <input type="tel"
                           id="Phone"
                           name="Phone"
                           placeholder="Enter phone number"
                           onblur="checkPhone()"
                           value="<?php echo htmlspecialchars($Phone); ?>">

                    <span class="error" id="PhoneError">
                        <?php echo $PhoneError; ?>
                    </span>
                </div>
            </fieldset>

            <fieldset>
                <legend>Account Information</legend>

                <div class="form-group">
                    <label for="Password">Password</label>

                    <input type="password"
                           id="Password"
                           name="Password"
                           placeholder="Enter password">

                    <span class="error" id="PasswordError">
                        <?php echo $PasswordError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="ConfirmPassword">Confirm Password</label>

                    <input type="password"
                           id="ConfirmPassword"
                           name="ConfirmPassword"
                           placeholder="Confirm password">

                    <span class="error" id="ConfirmPasswordError">
                        <?php echo $ConfirmPasswordError; ?>
                    </span>
                </div>
            </fieldset>

            <p id="ResultText">
                <?php echo $ResultText; ?>
            </p>

            <div class="form-buttons">
                <input type="submit" value="Create Account">
                <input type="reset" value="Clear Form">
            </div>

            <p class="login-link">
                Already registered?
                <a href="organizer-login.php">Login Here</a>
            </p>

        </form>
    </main>

    <footer class="org-footer">
        <p>Campus Event Board | Organizer Portal</p>
    </footer>

</body>
</html>
