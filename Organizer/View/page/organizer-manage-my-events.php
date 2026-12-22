<?php
include "../../Controller/organizer-manage-my-events-controller.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Manage My Events</title>

    <link rel="stylesheet" href="../css/style.css?v=<?php echo filemtime('../css/style.css'); ?>" />
    <script src="../js/checkEventID.js" defer></script>
  </head>

  <body>
    <div class="header">
      <img
        src="../image/organizer-banner.png"
        alt="Campus Event Board"
        class="header-image"
      />

      <div class="header-text">
        <h1>Campus Event Board</h1>
        <h2>Organizer Workspace</h2>
      </div>
    </div>

    <nav class="manage-nav">
      <a href="organizer-login.php">Login</a>
      <a href="organizer-registration.php">Registration</a>
      <a href="organizer-create-events.php">Create Event</a>
      <a href="organizer-manage-my-events.php">Manage Events</a>
      <a href="organizer-view-registrations.php">Registrations</a>
      <a href="organizer-cancel-events.php">Cancel Event</a>
    </nav>

    <div class="manage-container">
      <h2>Manage My Events</h2>
      <p>Review the event information and available actions</p>

      <form id="ManageEventForm" method="post" action="" novalidate>
        <fieldset>
          <legend>Event Details</legend>

          <label for="eventID">Event ID</label>
          <input
            type="text"
            id="eventID"
            name="eventID"
            placeholder="Enter event ID"
            onblur="checkEventID()"
            value="<?php echo htmlspecialchars($eventID ?? ''); ?>"
          />
          <p id="idError" class="manage-error"><?php echo $idError ?? ''; ?></p>

          <label for="eventTitle">Event Title</label>
          <input
            type="text"
            id="eventTitle"
            name="eventTitle"
            placeholder="Enter event title"
            value="<?php echo htmlspecialchars($eventTitle ?? ''); ?>"
          />
          <p id="titleError" class="manage-error"><?php echo $titleError ?? ''; ?></p>

          <label for="eventDate">Event Date</label>
          <input
            type="date"
            id="eventDate"
            name="eventDate"
            value="<?php echo htmlspecialchars($eventDate ?? ''); ?>"
          />
          <p id="dateError" class="manage-error"><?php echo $dateError ?? ''; ?></p>

          <label for="eventTime">Event Time</label>
          <input
            type="time"
            id="eventTime"
            name="eventTime"
            value="<?php echo htmlspecialchars($eventTime ?? ''); ?>"
          />
          <p id="timeError" class="manage-error"><?php echo $timeError ?? ''; ?></p>

          <label for="venue">Venue</label>
          <input
            type="text"
            id="venue"
            name="venue"
            placeholder="Enter venue"
            value="<?php echo htmlspecialchars($venue ?? ''); ?>"
          />
          <p id="venueError" class="manage-error"><?php echo $venueError ?? ''; ?></p>

          <label for="category">Event Category</label>

          <select id="category" name="category">
            <option value="">Select category</option>
            <option value="Workshop" <?php if (($category ?? '') == "Workshop") echo "selected"; ?>>Workshop</option>
            <option value="Seminar" <?php if (($category ?? '') == "Seminar") echo "selected"; ?>>Seminar</option>
            <option value="Competition" <?php if (($category ?? '') == "Competition") echo "selected"; ?>>Competition</option>
            <option value="Cultural" <?php if (($category ?? '') == "Cultural") echo "selected"; ?>>Cultural</option>
            <option value="Sports" <?php if (($category ?? '') == "Sports") echo "selected"; ?>>Sports</option>
            <option value="Other" <?php if (($category ?? '') == "Other") echo "selected"; ?>>Other</option>
          </select>

          <p id="categoryError" class="manage-error"><?php echo $categoryError ?? ''; ?></p>

          <label for="seats">Available Seats</label>
          <input
            type="number"
            id="seats"
            name="seats"
            placeholder="Enter available seats"
            value="<?php echo htmlspecialchars($seats ?? ''); ?>"
          />
          <p id="seatsError" class="manage-error"><?php echo $seatsError ?? ''; ?></p>

          <label for="description">Event Description</label>

          <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Enter event description"
          ><?php echo htmlspecialchars($description ?? ''); ?></textarea>

          <p id="descriptionError" class="manage-error"><?php echo $descriptionError ?? ''; ?></p>

          <label for="action">Select Action</label>

          <select id="action" name="action">
            <option value="">Select action</option>
            <option value="Edit" <?php if (($action ?? '') == "Edit") echo "selected"; ?>>Edit</option>
            <option value="Delete" <?php if (($action ?? '') == "Delete") echo "selected"; ?>>Delete</option>
          </select>

          <p id="actionError" class="manage-error"><?php echo $actionError ?? ''; ?></p>
        </fieldset>

        <div class="manage-buttons">
          <input type="submit" value="Submit" />
          <input type="reset" value="Clear" />
        </div>

        <p id="manageResult"><?php echo htmlspecialchars($manageResult ?? ''); ?></p>
      </form>
    </div>

    <footer class="manage-footer">
      <p>Campus Event Board | Organizer Panel</p>
    </footer>

    <script>
      document.getElementById("ManageEventForm").addEventListener("reset", function (e) {
        e.preventDefault();
        this.querySelectorAll("input:not([type='submit']):not([type='reset']), textarea").forEach(function (el) {
          el.value = "";
        });
        this.querySelectorAll("select").forEach(function (el) {
          el.selectedIndex = 0;
        });
        this.querySelectorAll(".manage-error, #manageResult").forEach(function (el) {
          el.textContent = "";
        });
      });
    </script>
  </body>
</html>
