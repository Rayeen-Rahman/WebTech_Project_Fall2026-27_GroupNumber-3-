<?php
include "../../Controller/ReviewEventController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Event | Campus Event Board</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../JS/review-event.js" defer></script>
</head>

<body>
    <div class="container">
        <div class="banner">
            <img src="../Image/Campus Event Board Banner.png" alt="Campus Event Board Banner">
        </div>

        <nav class="topnav">
            <a href="Login.php">Login</a>
            <a href="Registration.php">Registration</a>
            <a href="ReviewEvent.php" class="active">Review Events</a>
            <a href="AddEvent.php">Add Event</a>
            <a href="AddUser.php">Add User</a>
            <a href="Notice.php">Notice</a>
        </nav>

        <h2>Review Event</h2>
        <p style="text-align: center;">Logged in as: <strong><?php echo htmlspecialchars($LoggedInAdmin); ?></strong></p>

        <form class="review-form" method="post" action="" onsubmit="return validateReview()" onreset="clearAllErrors()">

            <fieldset>
                <legend>Event Information</legend>
                <table>
                    <tr>
                        <td><label for="EventID">Event ID :</label></td>
                        <td>
                            <input type="text" id="EventID" name="EventID" placeholder="Example: EVT-1234" value="<?php echo htmlspecialchars($EventID); ?>" oninput="checkEventID()">
                            <p class="error" id="EventIDError"><?php echo $EventIDError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="EventTitle">Event Title :</label></td>
                        <td>
                            <input type="text" id="EventTitle" name="EventTitle" placeholder="Enter Event Title" value="<?php echo htmlspecialchars($EventTitle); ?>">
                            <p class="error" id="EventTitleError"><?php echo $EventTitleError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="OrganizerEmail">Organizer Email :</label></td>
                        <td>
                            <input type="text" id="OrganizerEmail" name="OrganizerEmail" placeholder="Enter Organizer Email" value="<?php echo htmlspecialchars($OrganizerEmail); ?>">
                            <p class="error" id="OrganizerEmailError"><?php echo $OrganizerEmailError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Review Decision</legend>
                <table>
                    <tr>
                        <td><label for="Decision">Decision :</label></td>
                        <td>
                            <select id="Decision" name="Decision" onchange="toggleReason()">
                                <option value="">Select Decision</option>
                                <option value="Approve" <?php if($Decision == "Approve") echo "selected"; ?>>Approve</option>
                                <option value="Reject" <?php if($Decision == "Reject") echo "selected"; ?>>Reject</option>
                            </select>
                            <p class="error" id="DecisionError"><?php echo $DecisionError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Reason">Rejection Reason :</label></td>
                        <td>
                            <textarea id="Reason" name="Reason" rows="4" placeholder="Enter reason if rejected" <?php if($Decision == "Approve") echo "disabled"; ?>><?php echo htmlspecialchars($Reason); ?></textarea>
                            <p class="error" id="ReasonError"><?php echo $ReasonError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <p id="ResultText" class="<?php echo ($Message != "") ? "success" : ""; ?>"><?php echo htmlspecialchars($Message); ?></p>

            <input type="submit" id="submit" value="Submit Review">
            <input type="reset" id="reset" value="Reset">

        </form>

        <?php if(!empty($Reviews)): ?>
        <fieldset style="max-width: 900px; margin: 20px auto;">
            <legend>Reviewed Events (Organizer Info via Foreign Key)</legend>
            <table>
                <tr>
                    <th>Event ID</th>
                    <th>Event Title</th>
                    <th>Organizer Email</th>
                    <th>Club Name</th>
                    <th>Decision</th>
                    <th>Reason</th>
                </tr>
                <?php foreach($Reviews as $rev): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rev["event_code"]); ?></td>
                    <td><?php echo htmlspecialchars($rev["event_title"]); ?></td>
                    <td><?php echo htmlspecialchars($rev["organizer_email"]); ?></td>
                    <td><?php echo htmlspecialchars($rev["club_name"]); ?></td>
                    <td><?php echo htmlspecialchars($rev["decision"]); ?></td>
                    <td><?php echo htmlspecialchars($rev["reason"] ?? ""); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </fieldset>
        <?php endif; ?>

        <footer>
            <p>Campus Event Board | Admin Portal</p>
        </footer>

    </div>
</body>
</html>
