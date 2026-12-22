<?php
include "../../Controller/StudentEventController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/student.css">

    <title>Browse Events</title>
</head>

<body>

<header class="header">
    <h1>Student Event Portal</h1>
    <p>Join events and explore new opportunities</p>
</header>

<nav class="topnav">
    <a href="StudentLogin.php">Login</a>
    <a href="StudentRegistration.php">Registration</a>
    <a href="StudentEvent.php">Browse Events</a>
</nav>

<main>

    <section class="page-heading">
        <h2>Explore Events</h2>
        <p>Find an event that matches your interests.</p>
    </section>

    <div class="search-box">

        <input type="text" id="SearchEvent"
        placeholder="Search by event name"
        oninput="searchEvents()">

        <select id="CategoryFilter" onchange="searchEvents()">

            <option value="All">All Categories</option>

            <option value="Seminar">Seminar</option>

            <option value="Sports">Sports</option>

            <option value="Workshop">Workshop</option>

            <option value="Cultural">Cultural</option>

        </select>

    </div>

    <div id="EventList"></div>

    <p id="EventResult"></p>

</main>

<script>
    window.eventData = <?php
        echo json_encode(
            $Events,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        );
    ?>;
</script>

<script src="../JS Validation/student.js"></script>

</body>
</html>
