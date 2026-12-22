<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . "/../../Controller/eventcontroller.php";
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <link rel="stylesheet" href="../Design/event.css">
</head>

<body>

    <div class="container">

        <div class="navbar">
            <h2>Event Board</h2>
            <div class="navlinks">
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="Register.php">Register</a>
            </div>
        </div>

        <div class="event-banner" data-event-id="<?php echo (int) $event["id"]; ?>">
            <h2 id="eventTitle"><?php echo htmlspecialchars($event["title"]); ?></h2>
            <p id="techBanner" class="banner-tag <?php echo $event["banner_key"] === "tech" ? "is-visible" : ""; ?>">Tech Track</p>
            <p id="sportsBanner" class="banner-tag <?php echo $event["banner_key"] === "sports" ? "is-visible" : ""; ?>">Sports Track</p>
            <p id="culturalBanner" class="banner-tag <?php echo $event["banner_key"] === "cultural" ? "is-visible" : ""; ?>">Cultural Track</p>
        </div>

        <?php if ($eventError !== ""): ?>
            <p class="form-error"><?php echo htmlspecialchars($eventError); ?></p>
        <?php endif; ?>

        <div class="event-layout">

            <div class="event-info">
                <p>Date: <span id="eventDate"><?php echo htmlspecialchars($event["date"]); ?></span></p>
                <p>Venue: <span id="eventVenue"><?php echo htmlspecialchars($event["venue"]); ?></span></p>
                <p>Category: <span id="eventCategory"><?php echo htmlspecialchars($event["category"]); ?></span></p>
                <p>Description:</p>
                <p id="eventDescription"><?php echo htmlspecialchars($event["description"]); ?></p>
            </div>

            <div class="event-side">
                <div class="countdown-box">
                    <h3>COUNTDOWN</h3>
                    <h3>Event Date: <span id="countdownDate"><?php echo htmlspecialchars($event["date"]); ?></span></h3>
                </div>

                <div class="seats-box">
                    <h3>
                        SEATS
                        <span id="registered"><?php echo (int) $event["registered"]; ?></span> /
                        <span id="totalSeats"><?php echo (int) $event["total_seats"]; ?></span>
                    </h3>
                </div>

                <a href="login.php">
                    <button type="button" class="loginButton">
                        Login to register
                    </button>
                </a>
            </div>

        </div>

    </div>

    <script src="../JS/register.js" defer></script>

</body>

</html>