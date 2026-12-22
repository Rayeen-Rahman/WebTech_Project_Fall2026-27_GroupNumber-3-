<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . "/../../Controller/indexcontroller.php";
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Event Board</title>
    <link rel="stylesheet" href="../Design/index.css">
</head>

<body>

    <div class="container">

        <!-- Navbar -->
        <div class="navbar">
            <h2>Event Board</h2>
            <div class="navlinks">
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="Register.php">Register</a>
            </div>
        </div>

        <!-- Hero Section -->
        <div class="hero">
            <h1>Find and Join Campus Events</h1>
            <p>Discover exciting events happening on your campus!</p>

            <form id="searchForm" method="get" action="index.php">
                <input type="text" id="searchInput" name="search" placeholder="Search events...">
                <input type="submit" id="searchButton" value="Search">
                <p id="searchError"></p>
            </form>
        </div>

        <!-- Category Filter -->
        <div class="filter">
            <input type="button" id="allBtn" value="All">
            <input type="button" id="seminarBtn" value="Seminar">
            <input type="button" id="sportsBtn" value="Sports">
            <input type="button" id="culturalBtn" value="Cultural">

            <label for="sortEvents">Sort by:</label>
            <select id="sortEvents" name="sort">
                <option value="ascending">Date: Earliest First</option>
                <option value="descending">Date: Latest First</option>
            </select>
        </div>

        <?php if ($indexError !== ""): ?>
            <p id="noEvents"><?php echo htmlspecialchars($indexError); ?></p>
        <?php endif; ?>

        <!-- Event Cards -->
        <h2 class="section-title">Upcoming Events</h2>

        <div id="eventList">
            <?php foreach ($events as $ev): ?>
                <div class="event-card">
                    <div class="event-image">image</div>
                    <div class="event-content">
                        <h3><?php echo htmlspecialchars($ev["title"]); ?></h3>
                        <p><?php echo htmlspecialchars($ev["date"]); ?> | <?php echo htmlspecialchars($ev["venue"]); ?></p>
                        <a href="event.php?id=<?php echo (int) $ev["id"]; ?>">
                            <button type="button" class="detailsButton">Details</button>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <p id="noEvents"></p>

        <!-- Footer -->
        <div class="footer">
            <p>Stay updated with upcoming campus events!</p>
            <p>Copyright 2026 | Campus Event Board</p>
        </div>

    </div>

    <script>
        window.INITIAL_EVENTS = <?php echo json_encode($events, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    </script>
    <script src="../JS/register.js" defer></script>

</body>

</html>