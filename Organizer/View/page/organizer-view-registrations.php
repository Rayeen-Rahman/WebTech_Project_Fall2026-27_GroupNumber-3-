<?php
include "../../Controller/organizer-view-registrations-controller.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>View Registrations</title>

    <link rel="stylesheet" href="../css/style.css?v=<?php echo filemtime('../css/style.css'); ?>" />
    <script src="../js/checkEventID.js" defer></script>
  </head>

  <body>
    <!-- Header -->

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

    <!-- Navigation -->

    <nav class="registration-nav">
      <a href="organizer-login.php">Login</a>
      <a href="organizer-registration.php">Registration</a>
      <a href="organizer-create-events.php">Create Event</a>
      <a href="organizer-manage-my-events.php">Manage Events</a>
      <a href="organizer-view-registrations.php">Registrations</a>
      <a href="organizer-cancel-events.php">Cancel Event</a>
    </nav>

    <!-- Main Content -->

    <main class="view-registration-container">
      <h2>View Event Registrations</h2>

      <p>Enter the event information to view its registrations</p>

      <form id="ViewRegistrationForm" method="post" action="" novalidate>
        <fieldset>
          <legend>Event Registration Information</legend>

          <label for="eventID">Event ID</label>

          <input
            type="text"
            id="eventID"
            name="eventID"
            placeholder="Enter event ID"
            onblur="checkEventID()"
            value="<?php echo htmlspecialchars($eventID ?? ''); ?>"
          />

          <p id="idError" class="registration-error"><?php echo $idError ?? ''; ?></p>

          <label for="eventTitle">Event Title</label>

          <input
            type="text"
            id="eventTitle"
            name="eventTitle"
            placeholder="Enter event title"
            value="<?php echo htmlspecialchars($eventTitle ?? ''); ?>"
          />

          <p id="titleError" class="registration-error"><?php echo $titleError ?? ''; ?></p>

          <label for="registrationDate">Registration Date</label>

          <input
            type="date"
            id="registrationDate"
            name="registrationDate"
            value="<?php echo htmlspecialchars($registrationDate ?? ''); ?>"
          />

          <p id="dateError" class="registration-error"><?php echo $dateError ?? ''; ?></p>
        </fieldset>

        <div class="view-registration-buttons">
          <input type="submit" value="View Registrations" />
          <input type="reset" value="Clear" />
        </div>

        <p id="registrationResult"><?php echo htmlspecialchars($registrationResult ?? ''); ?></p>
      </form>

      <?php if (!empty($registrations)): ?>
        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 16px; border-collapse: collapse;">
          <thead>
            <tr>
              <th>ID</th>
              <th>Student Name</th>
              <th>Student Email</th>
              <th>Registration Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($registrations as $reg): ?>
              <tr>
                <td><?php echo htmlspecialchars($reg["id"]); ?></td>
                <td><?php echo htmlspecialchars($reg["student_name"]); ?></td>
                <td><?php echo htmlspecialchars($reg["student_email"]); ?></td>
                <td><?php echo htmlspecialchars($reg["registration_date"]); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </main>

    <!-- Footer -->

    <footer class="registration-footer">
      <p>Campus Event Board | Organizer Panel</p>
    </footer>

    <script>
      document.getElementById("ViewRegistrationForm").addEventListener("reset", function (e) {
        e.preventDefault();
        this.querySelectorAll("input:not([type='submit']):not([type='reset'])").forEach(function (el) {
          el.value = "";
        });
        this.querySelectorAll(".registration-error, #registrationResult").forEach(function (el) {
          el.textContent = "";
        });
      });
    </script>
  </body>
</html>
