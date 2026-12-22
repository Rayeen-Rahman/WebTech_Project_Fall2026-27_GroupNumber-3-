<?php
include "../../Controller/organizer-cancel-events-controller.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Cancel Event</title>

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

    <nav class="cancel-nav">
      <a href="organizer-login.php">Login</a>
      <a href="organizer-registration.php">Registration</a>
      <a href="organizer-create-events.php">Create Event</a>
      <a href="organizer-manage-my-events.php">Manage Events</a>
      <a href="organizer-view-registrations.php">Registrations</a>
      <a href="organizer-cancel-events.php">Cancel Event</a>
    </nav>

    <div class="cancel-container">
      <h2>Cancel an Event</h2>

      <p class="cancel-description">
        Please provide the event information and cancellation reason
      </p>

      <form id="CancelEventForm" method="post" action="" novalidate>
        <fieldset>
          <legend>Event Information</legend>

          <label for="eventID">Event ID</label>
          <input
            type="text"
            id="eventID"
            name="eventID"
            placeholder="Enter event ID"
            onblur="checkEventID()"
            value="<?php echo htmlspecialchars($eventID ?? ''); ?>"
          />
          <p id="idError" class="cancel-error"><?php echo $idError ?? ''; ?></p>

          <label for="eventTitle">Event Title</label>
          <input
            type="text"
            id="eventTitle"
            name="eventTitle"
            placeholder="Enter event title"
            value="<?php echo htmlspecialchars($eventTitle ?? ''); ?>"
          />
          <p id="titleError" class="cancel-error"><?php echo $titleError ?? ''; ?></p>

          <label for="eventDate">Event Date</label>
          <input
            type="date"
            id="eventDate"
            name="eventDate"
            value="<?php echo htmlspecialchars($eventDate ?? ''); ?>"
          />
          <p id="dateError" class="cancel-error"><?php echo $dateError ?? ''; ?></p>

          <label for="reason">Cancellation Reason</label>

          <textarea
            id="reason"
            name="reason"
            rows="5"
            placeholder="Explain why you want to cancel this event"
          ><?php echo htmlspecialchars($reason ?? ''); ?></textarea>

          <p id="reasonError" class="cancel-error"><?php echo $reasonError ?? ''; ?></p>

          <div class="cancel-confirm">
            <input
              type="checkbox"
              id="confirmation"
              name="confirmation"
              <?php if (!empty($confirmation)) echo "checked"; ?>
            />

            <label for="confirmation">
              I confirm that I want to cancel this event.
            </label>
          </div>

          <p id="confirmError" class="cancel-error"><?php echo $confirmError ?? ''; ?></p>
        </fieldset>

        <div class="cancel-buttons">
          <input type="submit" value="Submit Request" />
          <input type="reset" value="Clear Form" />
        </div>

        <p id="cancelResult"><?php echo htmlspecialchars($cancelResult ?? ''); ?></p>
      </form>
    </div>

    <footer class="cancel-footer">
      <p>Campus Event Board | Organizer Panel</p>
    </footer>

    <script>
      document.getElementById("CancelEventForm").addEventListener("reset", function (e) {
        e.preventDefault();
        this.querySelectorAll("input:not([type='submit']):not([type='reset']):not([type='checkbox']), textarea").forEach(function (el) {
          el.value = "";
        });
        this.querySelectorAll("input[type='checkbox']").forEach(function (el) {
          el.checked = false;
        });
        this.querySelectorAll(".cancel-error, #cancelResult").forEach(function (el) {
          el.textContent = "";
        });
      });
    </script>
  </body>
</html>
