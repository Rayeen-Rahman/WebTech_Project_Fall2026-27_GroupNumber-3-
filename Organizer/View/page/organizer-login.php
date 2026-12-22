<?php
include "../../Controller/organizer-login-controller.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Organizer Login</title>

    <link rel="stylesheet" href="../css/style.css?v=<?php echo filemtime('../css/style.css'); ?>">
</head>

<body>

    <div class="header">
        <img src="../image/organizer-banner.png"
             alt="Campus Event Board"
             class="header-image">

        <div class="header-text">
            <h1>Campus Event Board</h1>
            <h2>Organizer Login</h2>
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

    <main class="login-container">

        <div class="login-heading">
            <h2>Organizer Login</h2>
            <p>Login to manage your campus events</p>
        </div>

        <form id="LoginForm" method="post" action="">

            <fieldset>
                <legend>Login Details</legend>

                <div class="form-group">
                    <label for="OrganizerID">Organizer ID</label>

                    <input type="text"
                           id="OrganizerID"
                           name="OrganizerID"
                           placeholder="Enter Organizer ID"
                           value="<?php echo htmlspecialchars($OrganizerID); ?>">

                    <span class="error" id="OrganizerIDError">
                        <?php echo $OrganizerIDError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="Email">Email Address</label>

                    <input type="email"
                           id="Email"
                           name="Email"
                           placeholder="Enter Email"
                           value="<?php echo htmlspecialchars($Email); ?>">

                    <span class="error" id="EmailError">
                        <?php echo $EmailError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label for="Password">Password</label>

                    <input type="password"
                           id="Password"
                           name="Password"
                           placeholder="Enter Password">

                    <span class="error" id="PasswordError">
                        <?php echo $PasswordError; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox"
                               name="remember"
                               value="yes"
                               <?php if($Remember) echo "checked"; ?>>
                        Remember Me
                    </label>
                </div>
            </fieldset>

            <p id="ResultText">
                <?php echo htmlspecialchars($ResultText); ?>
            </p>

            <div class="form-buttons">
                <input type="submit" value="Login">
                <input type="reset" value="Clear">
            </div>

            <p class="login-link">
                Don't have an account?
                <a href="organizer-registration.php">Register Here</a>
            </p>

        </form>
    </main>

    <footer class="org-footer">
        <p>Campus Event Board | Organizer Portal</p>
    </footer>

</body>
</html>
