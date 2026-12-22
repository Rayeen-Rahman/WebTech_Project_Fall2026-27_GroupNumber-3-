<?php
include "../../Controller/organizer-create-events-controller.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Create Event</title>

    <link rel="stylesheet" href="../css/style.css?v=<?php echo filemtime('../css/style.css'); ?>" />
    <script src="../js/checkEventTitle.js" defer></script>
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
        <h2>Organizer Panel</h2>
      </div>
    </div>

    <nav class="event-nav">
      <a href="organizer-login.php">Login</a>
      <a href="organizer-registration.php">Registration</a>
      <a href="organizer-create-events.php">Create Event</a>
      <a href="organizer-manage-my-events.php">Manage Events</a>
      <a href="organizer-view-registrations.php">Registrations</a>
      <a href="organizer-cancel-events.php">Cancel Event</a>
    </nav>

    <div class="event-container">
      <h2>Create a New Event</h2>

      <p class="event-subtitle">
        Enter the information about your upcoming event
      </p>

      <form id="EventForm" method="post" action="" novalidate>
        <fieldset>
          <legend>Event Information</legend>

          <label for="eventTitle">Event Title</label>
          <input
            type="text"
            id="eventTitle"
            name="eventTitle"
            placeholder="Enter event title"
            onblur="checkEventTitle()"
            value="<?php echo htmlspecialchars($eventTitle); ?>"
          />
          <p id="titleError" class="event-error"><?php echo $titleError; ?></p>

          <label for="eventDate">Event Date</label>
          <input
            type="date"
            id="eventDate"
            name="eventDate"
            value="<?php echo htmlspecialchars($eventDate); ?>"
          />
          <p id="dateError" class="event-error"><?php echo $dateError; ?></p>

          <label for="eventTime">Event Time</label>
          <input
            type="time"
            id="eventTime"
            name="eventTime"
            value="<?php echo htmlspecialchars($eventTime); ?>"
          />
          <p id="timeError" class="event-error"><?php echo $timeError; ?></p>

          <label for="venue">Venue</label>
          <input
            type="text"
            id="venue"
            name="venue"
            placeholder="Enter event venue"
            value="<?php echo htmlspecialchars($venue); ?>"
          />
          <p id="venueError" class="event-error"><?php echo $venueError; ?></p>

          <label for="category">Event Category</label>

          <select id="category" name="category">
            <option value="">Select a category</option>
            <option value="Workshop" <?php if ($category == "Workshop") echo "selected"; ?>>Workshop</option>
            <option value="Seminar" <?php if ($category == "Seminar") echo "selected"; ?>>Seminar</option>
            <option value="Competition" <?php if ($category == "Competition") echo "selected"; ?>>Competition</option>
            <option value="Cultural" <?php if ($category == "Cultural") echo "selected"; ?>>Cultural</option>
            <option value="Sports" <?php if ($category == "Sports") echo "selected"; ?>>Sports</option>
            <option value="Other" <?php if ($category == "Other") echo "selected"; ?>>Other</option>
          </select>

          <p id="categoryError" class="event-error"><?php echo $categoryError; ?></p>

          <label for="seats">Available Seats</label>
          <input
            type="number"
            id="seats"
            name="seats"
            placeholder="Enter available seats"
            value="<?php echo htmlspecialchars($seats); ?>"
          />
          <p id="seatsError" class="event-error"><?php echo $seatsError; ?></p>

          <label for="description">Event Description</label>

          <textarea
            id="description"
            name="description"
            rows="5"
            placeholder="Write about your event"
          ><?php echo htmlspecialchars($description); ?></textarea>

          <p id="descriptionError" class="event-error"><?php echo $descriptionError; ?></p>
        </fieldset>

        <div class="event-buttons">
          <input type="submit" value="Submit Event" />
          <input type="reset" value="Clear Form" />
        </div>

        <p id="eventResult"><?php echo htmlspecialchars($eventResult); ?></p>
      </form>
    </div>

    <footer class="event-footer">
      <p>Campus Event Board | Organizer Panel</p>
    </footer>

    <script>
      document.getElementById("EventForm").addEventListener("reset", function (e) {
        e.preventDefault();
        this.querySelectorAll("input:not([type='submit']):not([type='reset']), textarea").forEach(function (el) {
          el.value = "";
        });
        this.querySelectorAll("select").forEach(function (el) {
          el.selectedIndex = 0;
        });
        this.querySelectorAll(".event-error, #eventResult").forEach(function (el) {
          el.textContent = "";
        });
      });
    </script>
  </body>
</html>
