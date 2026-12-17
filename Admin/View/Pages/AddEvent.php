<?php
include "../../Controller/AddEventController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event | Campus Event Board</title>
    <link rel="stylesheet" href="../Design/style.css">
    <script src="../JS/add-event.js" defer></script>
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
            <a href="AddEvent.php" class="active">Add Event</a>
            <a href="AddUser.php">Add User</a>
            <a href="Notice.php">Notice</a>
        </nav>

        <h2>Add Event</h2>
        <p style="text-align: center;">Logged in as: <strong><?php echo htmlspecialchars($LoggedInAdmin); ?></strong></p>

        <form class="add-event-form" method="post" action="" onsubmit="return validateEvent()" onreset="clearAllErrors()">

            <fieldset>
                <legend>Event Information</legend>
                <table>
                    <tr>
                        <td><label for="EventTitle">Event Title :</label></td>
                        <td>
                            <input type="text" id="EventTitle" name="EventTitle" placeholder="Enter Event Title" value="<?php echo htmlspecialchars($EventTitle); ?>">
                            <input type="text" id="EventTitle" name="EventTitle" placeholder="Enter Event Title" value="<?php echo htmlspecialchars($EventTitle); ?>" oninput="checkEvent()">
                            <p class="error" id="EventTitleError"><?php echo $EventTitleError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="EventDate">Event Date :</label></td>
                        <td>
                            <input type="date" id="EventDate" name="EventDate" value="<?php echo htmlspecialchars($EventDate); ?>">
                            <p class="error" id="EventDateError"><?php echo $EventDateError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="EventTime">Event Time :</label></td>
                        <td>
                            <input type="time" id="EventTime" name="EventTime" value="<?php echo htmlspecialchars($EventTime); ?>">
                            <p class="error" id="EventTimeError"><?php echo $EventTimeError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Venue">Venue :</label></td>
                        <td>
                            <input type="text" id="Venue" name="Venue" placeholder="Enter Event Venue" value="<?php echo htmlspecialchars($Venue); ?>">
                            <p class="error" id="VenueError"><?php echo $VenueError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Category">Category :</label></td>
                        <td>
                            <select id="Category" name="Category">
                                <option value="">Select Category</option>
                                <option value="Workshop" <?php if($Category == "Workshop") echo "selected"; ?>>Workshop</option>
                                <option value="Seminar" <?php if($Category == "Seminar") echo "selected"; ?>>Seminar</option>
                                <option value="Competition" <?php if($Category == "Competition") echo "selected"; ?>>Competition</option>
                                <option value="Cultural" <?php if($Category == "Cultural") echo "selected"; ?>>Cultural</option>
                                <option value="Sports" <?php if($Category == "Sports") echo "selected"; ?>>Sports</option>
                                <option value="Other" <?php if($Category == "Other") echo "selected"; ?>>Other</option>
                            </select>
                            <p class="error" id="CategoryError"><?php echo $CategoryError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="AvailableSeats">Available Seats :</label></td>
                        <td>
                            <input type="number" id="AvailableSeats" name="AvailableSeats" placeholder="Enter Number of Seats" value="<?php echo htmlspecialchars($AvailableSeats); ?>">
                            <p class="error" id="AvailableSeatsError"><?php echo $AvailableSeatsError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Description">Description :</label></td>
                        <td>
                            <textarea id="Description" name="Description" rows="5" placeholder="Write Event Description"><?php echo htmlspecialchars($Description); ?></textarea>
                            <p class="error" id="DescriptionError"><?php echo $DescriptionError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <p id="ResultText" class="<?php echo ($Message != "") ? "success" : ""; ?>"><?php echo htmlspecialchars($Message); ?></p>

            <input type="submit" id="submit" value="Add Event">
            <input type="reset" id="reset" value="Reset">

        </form>

        <footer>
            <p>Campus Event Board | Admin Portal</p>
        </footer>

    </div>
</body>
</html>
